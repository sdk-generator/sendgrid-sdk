<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Marketing\Segments\BySegmentId\Get\Response404\Errors;

final class Response404 extends DTO
{
    #[Required]
    public Errors $errors;
}
