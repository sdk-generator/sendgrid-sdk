<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToAllowListResponse500Errors;

final class AddIpToAllowListResponse500 extends DTO
{
    public AddIpToAllowListResponse500Errors $errors;
}
