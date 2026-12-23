<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteContactIdentifierResponse202 extends DTO
{
    #[Required]
    public stdClass $job_id;
}
