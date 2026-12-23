<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListSubUserAssignedToIpResponse401ErrorsItem extends DTO
{
    public string $field;

    public string $message;
}
