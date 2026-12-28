<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbSegmentsConditionsArray;

final class ContactdbSegmentsId200 extends DTO
{
    #[Required]
    public ContactdbSegmentsConditionsArray $conditions;

    #[Required]
    public float $id;

    public int $list_id;

    #[Required]
    public string $name;

    public float $recipient_count;
}
