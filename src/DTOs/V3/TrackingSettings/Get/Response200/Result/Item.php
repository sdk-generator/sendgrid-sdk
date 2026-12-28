<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\TrackingSettings\Get\Response200\Result;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $description;

    public bool $enabled;

    public string $name;

    public string $title;
}
