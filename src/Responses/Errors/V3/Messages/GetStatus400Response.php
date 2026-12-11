<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\V3\Messages;

final class GetStatus400Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\Responses\Errors\V3\Messages\GetStatus400\ErrorsItemResponseArray $errors;
}
