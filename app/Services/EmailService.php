<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function send($to, $subject, $body)
    {
        Mail::raw($body, function ($message) use ($to, $subject) {

            $message->to($to)
                ->subject($subject);
        });

        return uniqid('mail_');
    }
}