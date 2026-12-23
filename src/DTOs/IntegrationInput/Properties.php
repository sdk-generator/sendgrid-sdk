<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IntegrationInput;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\DestinationRegion1;

final class Properties extends DTO
{
    #[Required]
    public DestinationRegion1 $destination_region;

    #[Required]
    public string $write_key;
}
