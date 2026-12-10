<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Support\DataTable;
use App\Support\Locale;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    /** Sortable columns of the subscribers table. */
    private const SORTS = ['email' => 'email', 'lang' => 'locale', 'joined' => 'created_at'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $this->filters($request);
        $subscribers = $this->query($filters)->latest()->latest('id');
        $total = NewsletterSubscriber::query()->count();

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $subscribers, self::SORTS, 'admin.subscribers.rows', 'subscribers', $total);
        }

        return view('admin.subscribers.index', [
            'subscribers' => DataTable::sort($request, $subscribers, self::SORTS)->paginate(config('admin.per_page'))->withQueryString(),
            'filters' => $filters,
            'total' => $total,
        ]);
    }

    /** The current list (search included) as a CSV file for a mailing tool. */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->query($this->filters($request))->oldest('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'name', 'language', 'joined']);
            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $s) {
                    fputcsv($out, [$s->email, $this->safeCell((string) $s->name), $s->locale, $s->created_at->toDateString()]);
                }
            });
            fclose($out);
        }, 'newsletter-subscribers-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('status', "{$subscriber->email} was removed from the newsletter list.");
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'lang' => ['nullable', 'in:'.implode(',', Locale::LANGS)],
        ]);
    }

    private function query(array $filters): Builder
    {
        return NewsletterSubscriber::query()
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('email', 'like', "%$term%")->orWhere('name', 'like', "%$term%")))
            ->when($filters['lang'] ?? null, fn (Builder $q, string $lang) => $q->where('locale', $lang));
    }

    /** Stops a typed name from running as a formula when the file is opened in a spreadsheet. */
    private function safeCell(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
