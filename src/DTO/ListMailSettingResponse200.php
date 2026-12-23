<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse200Result;

final class ListMailSettingResponse200 extends DTO
{
    #[Required]
    public ListMailSettingResponse200Result $result;
}
