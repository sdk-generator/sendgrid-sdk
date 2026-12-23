<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DeleteSenderResponse403ErrorsItem extends DTO
{
    public string $field;

    public string $message;
}
