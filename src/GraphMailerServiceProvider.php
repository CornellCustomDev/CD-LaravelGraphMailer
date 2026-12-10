<?php

namespace CornellCustomDev\LaravelStarterKit\GraphMailer;

use CornellCustomDev\LaravelStarterKit\GraphMailer\Console\SendTestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Mailer\Bridge\MicrosoftGraph\Transport\MicrosoftGraphTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Transport\TransportInterface;

class GraphMailerServiceProvider extends ServiceProvider
{
    const string INSTALL_CONFIG_TAG = 'microsoft-graph-mailer-config';

    public function register(): void
    {
        $this->mergeConfigFrom(
            path: __DIR__.'/../config/microsoft-graph-mailer.php',
            key: 'microsoft-graph-mailer',
        );

        if (! config()->has('mail.mailers.microsoft-graph')) {
            config()->set('mail.mailers.microsoft-graph', ['transport' => 'microsoft-graph']);
        }
    }

    public function boot(): void
    {
        Mail::extend('microsoft-graph', fn (): TransportInterface => $this->makeTransport());

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/microsoft-graph-mailer.php' => config_path('microsoft-graph-mailer.php'),
            ], 'starterkit:'.self::INSTALL_CONFIG_TAG);

            $this->commands([SendTestMail::class]);
        }
    }

    /**
     * Build the Graph sendMail transport from the Entra app credentials in config('microsoft-graph-mailer').
     */
    private function makeTransport(): TransportInterface
    {
        $missing = array_filter(
            ['tenant_id', 'client_id', 'client_secret'],
            fn (string $key): bool => blank(config('microsoft-graph-mailer.'.$key)),
        );

        if ($missing) {
            throw new InvalidArgumentException(
                'The Microsoft Graph mailer is missing '.implode(', ', $missing)
                .'. Set MICROSOFT_GRAPH_TENANT_ID, MICROSOFT_GRAPH_CLIENT_ID and MICROSOFT_GRAPH_CLIENT_SECRET.'
            );
        }

        return new MicrosoftGraphTransportFactory(client: HttpClient::create())->create(new Dsn(
            scheme: 'microsoftgraph+api',
            host: 'default',
            user: config('microsoft-graph-mailer.client_id'),
            password: config('microsoft-graph-mailer.client_secret'),
            options: [
                'tenantId' => config('microsoft-graph-mailer.tenant_id'),
                'noSave' => ! config('microsoft-graph-mailer.save_to_sent_items'),
            ],
        ));
    }
}
