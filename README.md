# CD-LaravelGraphMailer

A Laravel mail transport that sends through the Microsoft Graph `sendMail` API, built on
[`symfony/microsoft-graph-mailer`](https://symfony.com/doc/current/mailer.html).

The package adds a `microsoft-graph` mailer and a `mail:test` Artisan command for checking a mailer with a live send.
It requires PHP 8.4 or later and Laravel 12 or 13.

## Installation

```bash
composer require cornell-custom-dev/laravel-graph-mailer
```

```dotenv
# File: .env
MAIL_MAILER=microsoft-graph
MAIL_FROM_ADDRESS=mailbox@cornell.edu
MICROSOFT_GRAPH_TENANT_ID=
MICROSOFT_GRAPH_CLIENT_ID=
MICROSOFT_GRAPH_CLIENT_SECRET=
# Optional: keep a copy in the sending mailbox's Sent Items (default false)
MICROSOFT_GRAPH_SAVE_TO_SENT_ITEMS=true
```

The package adds a `microsoft-graph` entry to `mail.mailers` when `config/mail.php` doesn't define one.

The Entra app credentials are read from `config('microsoft-graph-mailer')`. See
[`config/microsoft-graph-mailer.php`](config/microsoft-graph-mailer.php) for the settings, or publish it to change them:

```bash
php artisan vendor:publish --tag=starterkit:microsoft-graph-mailer-config
```

## Entra app requirements

Email services helps set these up:

- The `Mail.Send` **application** permission on Microsoft Graph for the Entra app.
- Permission to send as the `MAIL_FROM_ADDRESS` mailbox.

These should be set up per-application:

- A client secret. Use the secret's **Value**, not its **Secret ID**: Entra shows the value only when the secret is
  created.

Graph always sends as the envelope sender, which is `MAIL_FROM_ADDRESS`.

## Checking a mailer

```bash
php artisan mail:test someone@cornell.edu
php artisan mail:test someone@cornell.edu --mailer=microsoft-graph
```

Graph errors are thrown as a `Symfony\Component\Mailer\Exception\HttpTransportException` that includes Microsoft's
response:

| Error | Usual cause |
|---|---|
| 401 `invalid_client`, `AADSTS7000215` | Wrong client secret, or the secret's ID instead of its value |
| 403 `ErrorAccessDenied` | The app lacks `Mail.Send`, or isn't allowed to send as `MAIL_FROM_ADDRESS` |
| 404 on `/users/<from>/sendMail` | `MAIL_FROM_ADDRESS` isn't a mailbox in the tenant |
