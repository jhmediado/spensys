<?php

namespace App\Mail\Adapters;

use App\Services\BrevoMailer;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Mail\Markdown;
use Illuminate\Notifications\AnonymousNotifiable;

class BrevoMailAdapter
{
    /**
     * Send a Laravel Mailable or MailMessage via Brevo API.
     *
     * @param  \Illuminate\Mail\Mailable|\Illuminate\Notifications\Messages\MailMessage  $message
     * @param  mixed  $notifiable
     * @return bool|mixed
     */
    public static function send($message, $notifiable = null)
    {
        $mailer = new BrevoMailer();

        // --- Case 1: normal Mailable -------------------------------------
        if ($message instanceof Mailable) {
            $message->build();
            $to = collect($message->to)->pluck('address')->first();
            $subject = $message->subject ?? '(No Subject)';
            $html = $message->render();

            if (empty($to)) {
                \Log::warning('BrevoMailAdapter: Mailable has no recipient.');
                return false;
            }

            return $mailer->send($to, $subject, $html);
        }

        // --- Case 2: MailMessage from notifications (Breeze etc.) ---------
        if ($message instanceof MailMessage) {
            $markdown = app(Markdown::class);

            $html = $markdown->render(
                $message->markdown ?? 'notifications::email',
                $message->data()
            )->toHtml();

            // ✅ Extract recipient email in every possible way
            $to =
                $notifiable?->routeNotificationFor('mail') // normal User model
                ?? ($notifiable->email ?? null)            // fallback if property exists
                ?? ($notifiable instanceof AnonymousNotifiable
                    ? $notifiable->routeNotificationFor('mail')
                    : null)
                ?? ($message->to ?? null);                 // last resort

            if (empty($to)) {
                \Log::warning('BrevoMailAdapter: no recipient email found for ' . get_class($message));
                return false;
            }

            $subject = $message->subject ?? config('app.name', 'Laravel');

            return $mailer->send($to, $subject, $html);
        }

        // --- Fallback -----------------------------------------------------
        \Log::warning('BrevoMailAdapter: unsupported message type ' . get_class($message));
        return false;
    }
}
