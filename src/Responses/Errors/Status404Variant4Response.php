<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status404Variant4Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\Responses\Errors\Status404Variant4\ErrorsItemResponseArray $errors;
}
