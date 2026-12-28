<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Segments\BySegmentId\Recipients\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbRecipient200Array;

final class Response200 extends DTO
{
    #[Required]
    public ContactdbRecipient200Array $recipients;
}
