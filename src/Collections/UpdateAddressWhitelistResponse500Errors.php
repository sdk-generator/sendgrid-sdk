<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateAddressWhitelistResponse500Errors extends TypedCollection
{
    protected Item $type;
}
