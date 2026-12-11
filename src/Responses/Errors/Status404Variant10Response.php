<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status404Variant10Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\Responses\Errors\Status404Variant10\ErrorsItemResponseArray $errors;
}
