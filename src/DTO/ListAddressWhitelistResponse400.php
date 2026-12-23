<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse400Errors;

final class ListAddressWhitelistResponse400 extends DTO
{
    public ListAddressWhitelistResponse400Errors $errors;
}
