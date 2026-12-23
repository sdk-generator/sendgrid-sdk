<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\ByRecipientId\Lists\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetRecipientListResponse200Lists;

final class Response200 extends DTO
{
    public GetRecipientListResponse200Lists $lists;
}
