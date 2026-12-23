<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Lists\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactDbListResponse200Lists;

final class Response200 extends DTO
{
    #[Required]
    public ListContactDbListResponse200Lists $lists;
}
