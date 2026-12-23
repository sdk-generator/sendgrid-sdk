<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse500Errors;

final class ListAddressWhitelistResponse500 extends DTO
{
    public ListAddressWhitelistResponse500Errors $errors;
}
