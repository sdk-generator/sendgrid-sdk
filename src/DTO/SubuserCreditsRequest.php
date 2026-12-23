<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{ResetFrequency, SubusersType};

final class SubuserCreditsRequest extends DTO
{
    public ResetFrequency $reset_frequency;

    #[Range(min: 1)]
    public int $total;

    #[Required]
    public SubusersType $type;
}
