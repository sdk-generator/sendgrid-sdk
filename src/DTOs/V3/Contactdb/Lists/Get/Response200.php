<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Lists\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbList2xxArray;

final class Response200 extends DTO
{
    #[Required]
    public ContactdbList2xxArray $lists;
}
