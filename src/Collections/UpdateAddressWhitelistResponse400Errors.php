<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateAddressWhitelistResponse400Errors extends TypedCollection
{
    protected Item $type;
}
