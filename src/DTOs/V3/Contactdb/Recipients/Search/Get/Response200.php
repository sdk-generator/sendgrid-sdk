<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSearchRecipientResponse200Recipients;

final class Response200 extends DTO
{
    public ListSearchRecipientResponse200Recipients $recipients;
}
