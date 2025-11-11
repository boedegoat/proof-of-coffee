<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'blockchain' => [
        'xellar_base_url' => env('XELLAR_BASE_URL'),
        'xellar_client_secret' => env('XELLAR_CLIENT_SECRET'),
        'rpc_url' => env('RPC_URL'),
        'chain_id' => env('CHAIN_ID'),
        'poc_vault_address' => env('POC_VAULT_ADDRESS'),
        'poc_token_address' => env('POC_TOKEN_ADDRESS'),
        'poc_token_name' => env('POC_TOKEN_NAME'),
        'poc_token_version' => env('POC_TOKEN_VERSION'),
        'owner_private_key' => env('OWNER_PRIVATE_KEY'),
        'owner_address' => env('OWNER_ADDRESS'),
    ],

];
