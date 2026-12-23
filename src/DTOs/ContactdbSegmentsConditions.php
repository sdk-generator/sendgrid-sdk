<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{AndOr, Operator};

final class ContactdbSegmentsConditions extends DTO
{
    public AndOr $and_or;

    #[Required]
    public string $field;

    #[Required]
    public Operator $operator;

    #[Required]
    public string $value;
}
