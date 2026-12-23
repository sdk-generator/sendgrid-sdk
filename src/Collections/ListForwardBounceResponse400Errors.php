<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardBounceResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardBounceResponse400Errors extends TypedCollection
{
    protected ListForwardBounceResponse400ErrorsItem $type;
}
