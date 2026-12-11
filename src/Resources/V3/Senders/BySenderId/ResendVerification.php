<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Senders\BySenderId;

final class ResendVerification extends \SendGridSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/v3/senders/{sender_id}/resend_verification',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status400Variant7Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\SendGridSDK\\Responses\\Errors\\Status404Variant6Response',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Resend Sender Identity Verification
     *
     * **This endpoint allows you to resend a sender identity verification email.**
     */
    public function post(int $sender_id, ?\SendGridSDK\Headers\V3\Senders\BySenderId\ResendVerification\Post $headers = null): void
    {
        $this->executeInputs(self::operation(self::POST), path: ['sender_id' => $sender_id], headers: $headers);
        return;
    }
}
