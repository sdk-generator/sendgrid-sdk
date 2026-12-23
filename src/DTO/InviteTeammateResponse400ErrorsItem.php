<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class InviteTeammateResponse400ErrorsItem extends DTO
{
    public string $field;

    public string $message;
}
