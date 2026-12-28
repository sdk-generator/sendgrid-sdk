<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Segments\BySegmentId;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbSegmentsConditionsArray;

final class Patch extends DTO
{
    public ContactdbSegmentsConditionsArray $conditions;

    public float $list_id;

    #[Required]
    public string $name;
}
