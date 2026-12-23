<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRecipientResponse200Recipients;

final class Response200 extends DTO
{
    #[Required]
    public ListRecipientResponse200Recipients $recipients;
}
