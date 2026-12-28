<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response202 extends DTO
{
    #[Required]
    public stdClass $job_id;
}
