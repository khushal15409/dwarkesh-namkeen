<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Contact form: every message is saved for the admin inbox, and also emailed when the shop has an email address. */
class ContactController extends Controller
{
    public function store(Request $request, StoreSettings $settings): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'msg' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'name.*' => __('dn.co.err.name'),
            'email.*' => __('dn.co.err.email'),
            'msg.*' => __('dn.co.err.form'),
        ]);

        $message = ContactMessage::query()->create([
            'name' => $data['name'], 'email' => $data['email'], 'message' => $data['msg'],
            'locale' => app()->getLocale(), 'ip' => $request->ip(),
        ]);

        if ($to = $settings->get('email')) {
            $this->email($message, $to, (string) $settings->get('brand'));
        }

        return back()->with('contact_sent', true);
    }

    /** The message is already saved, so a mail failure is logged rather than shown to the sender. */
    private function email(ContactMessage $message, string $to, string $brand): void
    {
        try {
            Mail::raw($message->message."\n\n— {$message->name} <{$message->email}>", function (Message $mail) use ($to, $message, $brand) {
                $mail->to($to)->replyTo($message->email, $message->name)->subject('Website message from '.$message->name.' – '.$brand);
            });
        } catch (Throwable $e) {
            Log::error('Contact message email failed', ['message' => $message->id, 'error' => $e->getMessage()]);
        }
    }
}
