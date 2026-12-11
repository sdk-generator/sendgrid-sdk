<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\V3\Marketing\Lists\ById;

final class DeleteStatus404Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\RecipientsArray $errors;
}
