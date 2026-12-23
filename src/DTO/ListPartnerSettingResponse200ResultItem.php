<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListPartnerSettingResponse200ResultItem extends DTO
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
