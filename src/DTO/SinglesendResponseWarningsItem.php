<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SinglesendResponseWarningsItem extends DTO
{
    public string $field;

    public string $message;

    public string $warning_id;
}
