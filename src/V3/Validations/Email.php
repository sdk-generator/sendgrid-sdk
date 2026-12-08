<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Validations;

final class Email extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** POST /v3/validations/email [operationId: ValidateEmail] */
    /**
     * Validate an email
     *
     * **This endpoint allows you to validate an email address.**
     */
    public static function post(\SendGridSDK\DTOs\V3\Validations\Email\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \SendGridSDK\Responses\V3\Validations\Email\Post
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Validations\Email::class)->post($body);
    }
}
