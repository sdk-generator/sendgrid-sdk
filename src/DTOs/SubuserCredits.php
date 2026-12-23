<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{ResetFrequency, SubusersType};

final class SubuserCredits extends DTO
{
    #[Required, Range(min: 0), NullableField]
    public ?int $remain;

    #[Required, NullableField]
    public ?ResetFrequency $reset_frequency;

    #[Required, Range(min: 0), NullableField]
    public ?int $total;

    #[Required]
    public SubusersType $type;

    #[Required, Range(min: 0), NullableField]
    public ?int $used;
}
