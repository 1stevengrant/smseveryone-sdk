<?php

use Illuminate\Http\Request;
use Ghijk\SmsEveryoneSdk\Data\WebhookReply;

it('parses a webhook request', function () {
    $request = Request::create('/sms/webhook', 'GET', [
        'username' => 'jimsbusiness',
        'password' => 's56sbdyte83fs',
        'originator' => '61400123456',
        'recipient' => '61400190499',
        'reference' => '4499850',
        'message_text' => 'Yes please',
    ]);

    $reply = WebhookReply::fromRequest($request);

    expect($reply)
        ->username->toBe('jimsbusiness')
        ->password->toBe('s56sbdyte83fs')
        ->originator->toBe('61400123456')
        ->recipient->toBe('61400190499')
        ->reference->toBe('4499850')
        ->messageText->toBe('Yes please');
});

it('handles missing query parameters', function () {
    $request = Request::create('/sms/webhook', 'GET', [
        'originator' => '61400123456',
        'message_text' => 'Hello',
    ]);

    $reply = WebhookReply::fromRequest($request);

    expect($reply)
        ->username->toBe('')
        ->password->toBe('')
        ->originator->toBe('61400123456')
        ->recipient->toBe('')
        ->reference->toBe('')
        ->messageText->toBe('Hello');
});

it('handles an empty request', function () {
    $request = Request::create('/sms/webhook', 'GET');

    $reply = WebhookReply::fromRequest($request);

    expect($reply)
        ->username->toBe('')
        ->password->toBe('')
        ->originator->toBe('')
        ->recipient->toBe('')
        ->reference->toBe('')
        ->messageText->toBe('');
});
