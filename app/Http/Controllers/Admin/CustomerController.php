<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use App\Models\User;
use App\Support\DataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    /** Sortable columns of the customers table. */
    private const SORTS = ['name' => 'name', 'joined' => 'created_at', 'orders' => 'orders_count', 'spent' => 'spent'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $this->filters($request);
        $customers = $this->withOrderTotals($this->filtered($filters))->latest()->latest('id');
        $total = User::query()->count();

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $customers, self::SORTS, 'admin.customers.rows', 'customers', $total);
        }

        return view('admin.customers.index', [
            'customers' => DataTable::sort($request, $customers, self::SORTS)->paginate(config('admin.per_page'))->withQueryString(),
            'filters' => $filters,
            'total' => $total,
            'blockedCount' => User::query()->whereNotNull('blocked_at')->count(),
        ]);
    }

    /** CSV of the customers the current search and filter show. */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->withOrderTotals($this->filtered($this->filters($request)))->oldest('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['name', 'email', 'mobile', 'address', 'pincode', 'orders', 'spent', 'status', 'joined']);
            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $c) {
                    fputcsv($out, [
                        $this->safeCell($c->name), $c->email, $c->phone, $this->safeCell((string) $c->address), $c->pincode,
                        $c->orders_count, (int) $c->spent, $c->isBlocked() ? 'blocked' : 'active', $c->created_at->toDateString(),
                    ]);
                }
            });
            fclose($out);
        }, 'customers-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create(): View
    {
        return view('admin.customers.form', ['customer' => new User]);
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        // A random password until the customer sets their own from the emailed link.
        $customer = User::query()->create($request->details() + ['password' => Str::random(40)]);
        $sent = $request->boolean('send_invite') && $this->sendResetLink($customer) === Password::RESET_LINK_SENT;

        return redirect()->route('admin.customers.show', $customer)->with('status', "{$customer->name} was added."
            .($sent ? ' A link to set their password was emailed to them.' : ' Set a password or send them a link so they can sign in.'));
    }

    public function edit(User $customer): View
    {
        return view('admin.customers.form', ['customer' => $customer]);
    }

    public function update(CustomerRequest $request, User $customer): RedirectResponse
    {
        $customer->update($request->details());

        return redirect()->route('admin.customers.show', $customer)->with('status', "{$customer->name}'s details were saved.");
    }

    /** Anonymises and soft-deletes the account; past orders stay with their own name and address. */
    public function destroy(User $customer): RedirectResponse
    {
        $customer->anonymise();

        return redirect()->route('admin.customers.index')->with('status', 'The customer was deleted. Their orders are kept.');
    }

    public function resetLink(User $customer): RedirectResponse
    {
        return $this->sendResetLink($customer) === Password::RESET_LINK_SENT
            ? back()->with('status', "A password reset link was emailed to {$customer->email}.")
            : back()->with('error', 'A link was sent a moment ago. Please wait a minute before sending another.');
    }

    public function password(Request $request, User $customer): RedirectResponse
    {
        $request->validate(['password' => ['required', 'confirmed', PasswordRule::min(8)->max(200)]], ['password.*' => 'Use at least 8 characters, typed the same twice.']);
        $customer->forceFill(['password' => $request->input('password'), 'remember_token' => Str::random(60)])->save();

        return back()->with('status', "{$customer->name}'s password was changed. Let them know the new password.");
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

    /** @return array{q?: ?string, status?: ?string} */
    private function filters(Request $request): array
    {
        return $request->validate(['q' => ['nullable', 'string', 'max:80'], 'status' => ['nullable', 'in:active,blocked']]);
    }

    private function filtered(array $filters): Builder
    {
        return User::query()
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('name', 'like', "%$term%")
                ->orWhere('email', 'like', "%$term%")
                ->when(preg_replace('/\D/', '', $term), fn (Builder $w, string $digits) => $w->orWhere('phone', 'like', "%$digits%"))))
            ->when(($filters['status'] ?? null) === 'active', fn (Builder $q) => $q->whereNull('blocked_at'))
            ->when(($filters['status'] ?? null) === 'blocked', fn (Builder $q) => $q->whereNotNull('blocked_at'));
    }

    private function sendResetLink(User $customer): string
    {
        return Password::broker('users')->sendResetLink(['email' => $customer->email]);
    }

    /** Stops a spreadsheet from running a cell as a formula. */
    private function safeCell(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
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
