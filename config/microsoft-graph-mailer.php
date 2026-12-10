<?php

return [
    /*
    |----------------------------------------------------------------------
    | Entra App Credentials
    |----------------------------------------------------------------------
    |
    | The Entra app registration that sends mail, which must be set in the
    | .env file. Use the client secret's value, not its secret ID.
    |
    | The app needs the Mail.Send application permission and permission to
    | send as MAIL_FROM_ADDRESS. Graph always sends as the envelope sender,
    | which is that address.
    |
    */
    'tenant_id' => env('MICROSOFT_GRAPH_TENANT_ID'),
    'client_id' => env('MICROSOFT_GRAPH_CLIENT_ID'),
    'client_secret' => env('MICROSOFT_GRAPH_CLIENT_SECRET'),

    /*
    |----------------------------------------------------------------------
    | Save To Sent Items
    |----------------------------------------------------------------------
    |
    | Whether Graph keeps a copy of each message in the sending mailbox's
    | Sent Items folder.
    |
    */
    'save_to_sent_items' => env('MICROSOFT_GRAPH_SAVE_TO_SENT_ITEMS', false),
];
