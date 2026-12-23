<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSegmentBodyConditions;

final class UpdateSegmentBody extends DTO
{
    public UpdateSegmentBodyConditions $conditions;

    public float $list_id;

    #[Required]
    public string $name;
}
