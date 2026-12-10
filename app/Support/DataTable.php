<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Server side of the admin DataTables. The first page is rendered into the HTML as usual;
 * after that the table asks the same URL for JSON (draw/start/length plus the filter form's fields)
 * and gets the rows rendered by the same Blade partial.
 *
 * Sorting comes in as ?sort=<key>&dir=asc|desc, where <key> must be listed in $sorts
 * (key => column name, or fn (Builder $query, string $dir)).
 */
final class DataTable
{
    public const MAX_LENGTH = 100;

    public static function requested(Request $request): bool
    {
        return $request->has('draw') && $request->expectsJson();
    }

    /** @param array<string, string|Closure> $sorts */
    public static function sort(Request $request, Builder $query, array $sorts): Builder
    {
        $key = $request->query('sort');
        if (! is_string($key) || ! isset($sorts[$key])) {
            return $query;
        }
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $sort = $sorts[$key];

        $query->reorder();
        $sort instanceof Closure ? $sort($query, $dir) : $query->orderBy($sort, $dir);

        return $query->orderBy($query->getModel()->getQualifiedKeyName(), $dir); // stable paging on ties
    }

    /** One page of rows for the table: counts plus the rows rendered by $view (which gets the models as $as). */
    public static function respond(Request $request, Builder $query, array $sorts, string $view, string $as, int $total): JsonResponse
    {
        $start = max(0, (int) $request->query('start', 0));
        $length = min(self::MAX_LENGTH, max(1, (int) $request->query('length', config('admin.per_page'))));
        $filtered = (clone $query)->toBase()->getCountForPagination();
        $rows = self::sort($request, $query, $sorts)->skip($start)->take($length)->get();

        return response()->json([
            'draw' => (int) $request->query('draw'),
            'total' => $total,
            'filtered' => $filtered,
            'rows' => view($view, [$as => $rows])->render(),
        ]);
    }
}
