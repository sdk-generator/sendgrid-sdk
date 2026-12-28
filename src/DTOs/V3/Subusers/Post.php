<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Subusers;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\SubusersRegion1;

final class Post extends DTO
{
    #[Required]
    public string $email;

    public bool $include_region;

    #[Required]
    public Strings $ips;

    #[Required]
    public string $password;

    public SubusersRegion1 $region;

    #[Required]
    public string $username;
}
