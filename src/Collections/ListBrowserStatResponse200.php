<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListBrowserStatResponse200Item;
use \TypedArray\TypedCollection;

final class ListBrowserStatResponse200 extends TypedCollection
{
    protected ListBrowserStatResponse200Item $type;
}
