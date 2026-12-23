<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListClientStatResponse200Item;
use \TypedArray\TypedCollection;

final class ListClientStatResponse200 extends TypedCollection
{
    protected ListClientStatResponse200Item $type;
}
