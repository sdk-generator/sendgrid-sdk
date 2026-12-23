<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class ListAddressWhitelistResponse404Errors extends TypedCollection
{
    protected Item $type;
}
