<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateSubuserRemainingCreditBody extends DTO
{
    #[Required]
    public int $allocation_update;
}
