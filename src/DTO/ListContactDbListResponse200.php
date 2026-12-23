<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactDbListResponse200Lists;

final class ListContactDbListResponse200 extends DTO
{
    #[Required]
    public ListContactDbListResponse200Lists $lists;
}
