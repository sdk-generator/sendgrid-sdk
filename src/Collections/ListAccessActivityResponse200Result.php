<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListAccessActivityResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListAccessActivityResponse200Result extends TypedCollection
{
    protected ListAccessActivityResponse200ResultItem $type;
}
