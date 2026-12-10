<?php

namespace CornellCustomDev\LaravelStarterKit\GraphMailer\Console;

use Illuminate\Console\Command;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class SendTestMail extends Command
{
    /**
     * @var string
     */
    protected $signature = 'mail:test
        {recipient : Address to send the test message to}
        {--mailer= : Mailer to send with (defaults to MAIL_MAILER)}';

    /**
     * @var string
     */
    protected $description = 'Send a plain test email to check a mailer, such as microsoft-graph';

    public function handle(): int
    {
        $mailerName = $this->option('mailer') ?: config('mail.default');
        $recipient = $this->argument('recipient');

        Mail::mailer($mailerName)->raw(
            'This is a test message from '.config('app.name').' sent with the "'.$mailerName.'" mailer.',
            fn (Message $message) => $message->to($recipient)->subject(config('app.name').' test email'),
        );

        $this->components->info('Sent a test email to '.$recipient.' from '.config('mail.from.address').' with the "'.$mailerName.'" mailer.');

        return self::SUCCESS;
    }
}
