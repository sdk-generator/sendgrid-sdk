<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListStatResponse200Item;
use \TypedArray\TypedCollection;

final class ListStatResponse200 extends TypedCollection
{
    protected ListStatResponse200Item $type;
}
