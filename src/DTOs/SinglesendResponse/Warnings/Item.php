<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SinglesendResponse\Warnings;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $field;

    public string $message;

    public string $warning_id;
}
