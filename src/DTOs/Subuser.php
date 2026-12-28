<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\SubusersRegion2;

final class Subuser extends DTO
{
    #[Required]
    public bool $disabled;

    #[Required]
    public string $email;

    #[Required]
    public float $id;

    public SubusersRegion2 $region;

    #[Required]
    public string $username;
}
