<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardBounceResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardBounceResponse401Errors extends TypedCollection
{
    protected ListForwardBounceResponse401ErrorsItem $type;
}
