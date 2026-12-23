<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardBounceResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardBounceResponse500Errors extends TypedCollection
{
    protected ListForwardBounceResponse500ErrorsItem $type;
}
