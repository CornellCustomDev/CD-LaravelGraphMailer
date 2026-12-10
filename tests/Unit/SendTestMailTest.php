<?php

namespace CornellCustomDev\LaravelStarterKit\GraphMailer\Tests\Unit;

use CornellCustomDev\LaravelStarterKit\GraphMailer\Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\SentMessage;

class SendTestMailTest extends TestCase
{
    /**
     * @return list<string>
     */
    private function recipientsSentWithArrayMailer(): array
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()
            ->flatMap(fn (SentMessage $message) => $message->getEnvelope()->getRecipients())
            ->map->getAddress()
            ->all();
    }

    public function test_sends_with_the_default_mailer(): void
    {
        config(['mail.default' => 'array', 'mail.from.address' => 'sender@cornell.edu']);

        $this->artisan('mail:test', ['recipient' => 'someone@cornell.edu'])->assertSuccessful();

        $this->assertSame(['someone@cornell.edu'], $this->recipientsSentWithArrayMailer());
    }

    public function test_sends_with_the_mailer_option_instead_of_the_default(): void
    {
        config(['mail.default' => 'log', 'mail.from.address' => 'sender@cornell.edu']);

        $this->artisan('mail:test', ['recipient' => 'someone@cornell.edu', '--mailer' => 'array'])->assertSuccessful();

        $this->assertSame(['someone@cornell.edu'], $this->recipientsSentWithArrayMailer());
    }
}
