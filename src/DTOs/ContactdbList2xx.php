<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ContactdbList2xx extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public int $recipient_count;
}
