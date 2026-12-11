<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status400Variant16Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\Responses\Errors\Status400Variant16\ErrorsItemResponseArray $errors;
}
