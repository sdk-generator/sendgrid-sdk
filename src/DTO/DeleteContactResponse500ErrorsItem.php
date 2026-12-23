<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DeleteContactResponse500ErrorsItem extends DTO
{
    public string $message;
}
