<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\Payments\PaymentService;
use App\Support\DataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Sortable columns of the orders table. */
    private const SORTS = ['date' => 'created_at', 'customer' => 'customer_name', 'items' => 'items_count', 'total' => 'total', 'status' => 'status'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'method' => ['nullable', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'payment' => ['nullable', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);
        $tz = config('admin.timezone');

        $orders = Order::query()
            ->withCount('items')
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('number', 'like', "%$term%")
                ->orWhere('customer_name', 'like', "%$term%")
                ->when(preg_replace('/\D/', '', $term), fn (Builder $w, string $digits) => $w->orWhere('customer_phone', 'like', "%$digits%"))))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['method'] ?? null, fn (Builder $q, string $method) => $q->where('payment_method', $method))
            ->when($filters['payment'] ?? null, fn (Builder $q, string $payment) => $q->where('payment_status', $payment))
            // Dates are picked in shop time; created_at is stored in UTC.
            ->when($filters['from'] ?? null, fn (Builder $q, string $from) => $q->where('created_at', '>=', Carbon::parse($from, $tz)->startOfDay()->utc()))
            ->when($filters['to'] ?? null, fn (Builder $q, string $to) => $q->where('created_at', '<=', Carbon::parse($to, $tz)->endOfDay()->utc()))
            ->latest()
            ->latest('id');

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $orders, self::SORTS, 'admin.orders.rows', 'orders', Order::query()->count());
        }

        return view('admin.orders.index', [
            'orders' => DataTable::sort($request, $orders, self::SORTS)->paginate(config('admin.per_page'))->withQueryString(),
            'filters' => $filters,
            'counts' => Order::query()->toBase()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    /** Full refund of a paid online order through Razorpay. */
    public function refund(Order $order, PaymentService $payments): RedirectResponse
    {
        if (! $order->isOnline() || ! $order->isPaid()) {
            return back()->with('error', 'Only paid online orders can be refunded.');
        }

        try {
            $payments->refund($order);
        } catch (RequestException $e) {
            Log::error('Razorpay refund failed', ['order' => $order->number, 'error' => $e->response->json('error.description')]);

            return back()->with('error', 'Razorpay did not accept the refund: '.($e->response->json('error.description') ?? 'please try again.'));
        } catch (ConnectionException) {
            return back()->with('error', 'Could not reach Razorpay. Check the connection and try again.');
        }

        return back()->with('status', "₹".number_format($order->total)." refunded for order {$order->number}. It reaches the customer in 5–7 working days.");
    }

    public function update(UpdateOrderStatusRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        if ($order->isCancelled()) {
            return back()->with('error', 'This order is cancelled, so its status can no longer change.');
        }

        $order = $orders->changeStatus($order, $request->validated('status'));
        $message = $order->isCancelled()
            ? "Order {$order->number} was cancelled and its packs are back in stock."
            : "Order {$order->number} is now “{$order->statusLabel()}”.";

        return redirect()->route('admin.orders.show', $order)->with('status', $message);
    }
}
