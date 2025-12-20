<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Contracts\Mail\Factory as MailFactory;
use Illuminate\Mail\Markdown;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot()
    {
        // Replace the default mail channel with our Brevo-powered channel
        $this->app->bind(MailChannel::class, function ($app) {
            return new class(
                $app->make(MailFactory::class),
                $app->make(Markdown::class)
            ) extends MailChannel {

                public function __construct(MailFactory $mailer, Markdown $markdown)
                {
                    parent::__construct($mailer, $markdown);
                }

                public function send($notifiable, $notification)
                {
                    $message = $notification->toMail($notifiable);

                    if (! $message) {
                        return;
                    }

                    // ✅ Pass $notifiable (the User) into the adapter
                    \App\Mail\Adapters\BrevoMailAdapter::send($message, $notifiable);
                }
            };
        });
        
        \App\Models\AssignedSubject::observe(\App\Observers\AssignedSubjectObserver::class);
    }
}
