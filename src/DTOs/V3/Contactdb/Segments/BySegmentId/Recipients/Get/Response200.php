<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Segments\BySegmentId\Recipients\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRecipientForSegmentResponse200Recipients;

final class Response200 extends DTO
{
    #[Required]
    public ListRecipientForSegmentResponse200Recipients $recipients;
}
