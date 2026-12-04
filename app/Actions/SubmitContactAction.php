<?php

namespace App\Actions;

use App\Mail\FormSubmissionNotificationMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class SubmitContactAction
{
    public function execute(array $data): ContactMessage
    {
        $message = ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'universe' => $data['universe'],
            'message' => $data['message'],
        ]);

        Mail::to(config('mail.from.address'))->queue(new FormSubmissionNotificationMail(
            'Nuevo mensaje de contacto ('.$message->universe.') — VenaPagar',
            "De: {$message->name} <{$message->email}>\nUniverso: {$message->universe}\n\n{$message->message}"
        ));

        return $message;
    }
}
