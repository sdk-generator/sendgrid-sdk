<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRecipientForSegmentResponse200Recipients;

final class ListRecipientForSegmentResponse200 extends DTO
{
    #[Required]
    public ListRecipientForSegmentResponse200Recipients $recipients;
}
