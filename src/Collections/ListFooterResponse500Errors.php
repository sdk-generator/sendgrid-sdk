<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListFooterResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListFooterResponse500Errors extends TypedCollection
{
    protected ListFooterResponse500ErrorsItem $type;
}
