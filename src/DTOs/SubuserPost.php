<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\SubuserPost\CreditAllocation;
use \SendGridSDK\Enums\SubusersRegion3;

final class SubuserPost extends DTO
{
    public CreditAllocation $credit_allocation;

    #[Required]
    public string $email;

    public SubusersRegion3 $region;

    #[Required]
    public float $user_id;

    #[Required]
    public string $username;
}
