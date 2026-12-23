<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse403Errors;

final class ListAddressWhitelistResponse403 extends DTO
{
    public ListAddressWhitelistResponse403Errors $errors;
}
