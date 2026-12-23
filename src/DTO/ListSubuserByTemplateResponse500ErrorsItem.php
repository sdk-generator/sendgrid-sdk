<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListSubuserByTemplateResponse500ErrorsItem extends DTO
{
    public string $field;

    public string $message;
}
