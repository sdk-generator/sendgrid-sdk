<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValueMap;

final class ListContactByEmailResponse200 extends DTO
{
    public ValueMap $result;
}
