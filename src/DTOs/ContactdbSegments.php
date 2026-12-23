<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbSegmentsConditions;

final class ContactdbSegments extends DTO
{
    #[Required]
    public ContactdbSegmentsConditions $conditions;

    public int $list_id;

    #[Required]
    public string $name;

    public float $recipient_count;
}
