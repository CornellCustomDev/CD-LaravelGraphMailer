<?php

namespace CornellCustomDev\LaravelStarterKit\GraphMailer\Tests\Unit;

use CornellCustomDev\LaravelStarterKit\GraphMailer\Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Symfony\Component\Mailer\Bridge\MicrosoftGraph\Transport\MicrosoftGraphApiTransport;

class GraphMailerServiceProviderTest extends TestCase
{
    public function test_builds_the_graph_transport_from_the_package_config(): void
    {
        config([
            'microsoft-graph-mailer.tenant_id' => 'tenant',
            'microsoft-graph-mailer.client_id' => 'client',
            'microsoft-graph-mailer.client_secret' => 'secret',
        ]);

        $this->assertInstanceOf(MicrosoftGraphApiTransport::class, Mail::mailer('microsoft-graph')->getSymfonyTransport());
    }

    public function test_names_the_missing_credentials(): void
    {
        config(['microsoft-graph-mailer.tenant_id' => 'tenant']);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('missing client_id, client_secret');

        Mail::mailer('microsoft-graph');
    }
}
