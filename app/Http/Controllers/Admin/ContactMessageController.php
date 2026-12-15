<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Inbox of contact-form messages. Opening one marks it read. */
class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:80'], 'show' => ['nullable', 'in:unread']]);

        $messages = ContactMessage::query()
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('name', 'like', "%$term%")->orWhere('email', 'like', "%$term%")->orWhere('message', 'like', "%$term%")))
            ->when(($filters['show'] ?? null) === 'unread', fn (Builder $q) => $q->unread())
            ->latest()
            ->latest('id')
            ->paginate(config('admin.per_page'))
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filters' => $filters,
            'total' => ContactMessage::query()->count(),
            'unread' => ContactMessage::query()->unread()->count(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->isRead()) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    /** Mark as read or unread. */
    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $read = $request->validate(['read' => ['required', 'boolean']])['read'];
        $message->forceFill(['read_at' => $read ? ($message->read_at ?? now()) : null])->save();

        return $read
            ? back()->with('status', 'Marked as read.')
            : redirect()->route('admin.messages.index')->with('status', "{$message->name}'s message is unread again.");
    }

    public function readAll(): RedirectResponse
    {
        ContactMessage::query()->unread()->update(['read_at' => now()]);

        return back()->with('status', 'All messages are marked as read.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'The message was deleted.');
    }
}
