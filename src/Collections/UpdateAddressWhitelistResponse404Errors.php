<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateAddressWhitelistResponse404Errors extends TypedCollection
{
    protected Item $type;
}
