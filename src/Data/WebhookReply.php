<?php

namespace Ghijk\SmsEveryoneSdk\Data;

use Illuminate\Http\Request;

final readonly class WebhookReply
{
    public function __construct(
        public string $username,
        public string $password,
        public string $originator,
        public string $recipient,
        public string $reference,
        public string $messageText,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            username: $request->query('username', ''),
            password: $request->query('password', ''),
            originator: $request->query('originator', ''),
            recipient: $request->query('recipient', ''),
            reference: $request->query('reference', ''),
            messageText: $request->query('message_text', ''),
        );
    }
}
