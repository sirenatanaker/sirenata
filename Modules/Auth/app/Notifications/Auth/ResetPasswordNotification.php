<?php

namespace Modules\Auth\Notifications\Auth;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi Admin - SIRENATA')
            ->view('auth::emails.reset-password', [
                'url' => $url,
                'user' => $notifiable,
                'expireMinutes' => (int) config('auth.passwords.users.expire', 60),
            ]);
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}
