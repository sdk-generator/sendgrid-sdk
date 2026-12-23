<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetClientStatResponse200Item;
use \TypedArray\TypedCollection;

final class GetClientStatResponse200 extends TypedCollection
{
    protected GetClientStatResponse200Item $type;
}
