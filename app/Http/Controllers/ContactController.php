<?php

namespace App\Http\Controllers;

use App\Services\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

/** Contact form: emails the shop (the store email, else the mail "from" address) with reply-to set to the sender. */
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

        $to = $settings->get('email') ?: config('mail.from.address');
        Mail::raw($data['msg']."\n\n— {$data['name']} <{$data['email']}>", function (Message $mail) use ($to, $data, $settings) {
            $mail->to($to)->replyTo($data['email'], $data['name'])->subject('Website message from '.$data['name'].' – '.$settings->get('brand'));
        });

        return back()->with('contact_sent', true);
    }
}
