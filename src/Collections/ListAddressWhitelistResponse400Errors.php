<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAddressWhitelistResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListAddressWhitelistResponse400Errors extends TypedCollection
{
    protected ListAddressWhitelistResponse400ErrorsItem $type;
}
