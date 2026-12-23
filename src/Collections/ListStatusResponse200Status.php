<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListStatusResponse200StatusItem;
use \TypedArray\TypedCollection;

final class ListStatusResponse200Status extends TypedCollection
{
    protected ListStatusResponse200StatusItem $type;
}
