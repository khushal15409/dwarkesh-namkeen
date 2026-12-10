<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /** Sortable columns of the customers table. */
    private const SORTS = ['name' => 'name', 'joined' => 'created_at', 'orders' => 'orders_count', 'spent' => 'spent'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:80']]);

        $customers = $this->withOrderTotals(User::query())
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('name', 'like', "%$term%")
                ->orWhere('email', 'like', "%$term%")
                ->when(preg_replace('/\D/', '', $term), fn (Builder $w, string $digits) => $w->orWhere('phone', 'like', "%$digits%"))))
            ->latest()
            ->latest('id');
        $total = User::query()->count();

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $customers, self::SORTS, 'admin.customers.rows', 'customers', $total);
        }

        return view('admin.customers.index', [
            'customers' => DataTable::sort($request, $customers, self::SORTS)->paginate(config('admin.per_page'))->withQueryString(),
            'filters' => $filters,
            'total' => $total,
        ]);
    }

    public function show(User $customer): View
    {
        $customer = $this->withOrderTotals(User::query())->findOrFail($customer->id);

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->withCount('items')->latest()->latest('id')->paginate(config('admin.per_page')),
            'addresses' => $customer->orders()->toBase()->select('address', 'pincode')->distinct()->limit(10)->get(),
        ]);
    }

    /** Blocks or unblocks a customer; a blocked customer is signed out and cannot sign in. */
    public function block(Request $request, User $customer): RedirectResponse
    {
        $blocked = $request->validate(['blocked' => ['required', 'boolean']])['blocked'];
        $customer->forceFill(['blocked_at' => $blocked ? now() : null])->save();

        return back()->with('status', $blocked
            ? "{$customer->name} is blocked and can no longer sign in."
            : "{$customer->name} can sign in again.");
    }

    /** Order count and money spent, leaving cancelled orders out of the spend. */
    private function withOrderTotals(Builder $query): Builder
    {
        return $query
            ->withCount('orders')
            ->withSum(['orders as spent' => fn (Builder|HasMany $q) => $q->where('status', '!=', 'cancelled')], 'total')
            ->withMax('orders as last_order_at', 'created_at');
    }
}
