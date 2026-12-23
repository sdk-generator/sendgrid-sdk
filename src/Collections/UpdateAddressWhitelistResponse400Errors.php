<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateAddressWhitelistResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateAddressWhitelistResponse400Errors extends TypedCollection
{
    protected UpdateAddressWhitelistResponse400ErrorsItem $type;
}
