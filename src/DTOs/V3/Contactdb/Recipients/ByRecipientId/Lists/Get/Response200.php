<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\ByRecipientId\Lists\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbList2xxArray;

final class Response200 extends DTO
{
    public ContactdbList2xxArray $lists;
}
