<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateContactDbListResponse200 extends DTO
{
    public int $id;

    public string $name;

    public int $recipient_count;
}
