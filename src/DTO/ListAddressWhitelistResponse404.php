<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse404Errors;

final class ListAddressWhitelistResponse404 extends DTO
{
    public ListAddressWhitelistResponse404Errors $errors;
}
