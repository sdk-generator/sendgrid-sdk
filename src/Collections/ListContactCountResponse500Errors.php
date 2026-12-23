<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListContactCountResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListContactCountResponse500Errors extends TypedCollection
{
    protected ListContactCountResponse500ErrorsItem $type;
}
