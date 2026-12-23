<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAccountIpsResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListAccountIpsResponse200Result extends TypedCollection
{
    protected ListAccountIpsResponse200ResultItem $type;
}
