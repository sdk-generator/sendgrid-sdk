<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\PartnerSettings\Get\Response200\Result;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $description;

    #[Required]
    public bool $enabled;

    #[Required]
    public string $name;

    #[Required]
    public string $title;
}
