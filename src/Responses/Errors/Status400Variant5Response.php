<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status400Variant5Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\RecipientsArray $errors;
}
