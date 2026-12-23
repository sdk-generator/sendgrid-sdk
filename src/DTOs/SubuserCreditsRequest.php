<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{ResetFrequency1, SubusersType1};

final class SubuserCreditsRequest extends DTO
{
    public ResetFrequency1 $reset_frequency;

    #[Range(min: 1)]
    public int $total;

    #[Required]
    public SubusersType1 $type;
}
