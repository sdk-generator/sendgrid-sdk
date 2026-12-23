<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Recipients\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRecipientsFromContactDbListResponse200Recipients;

final class Response200 extends DTO
{
    public ListRecipientsFromContactDbListResponse200Recipients $recipients;
}
