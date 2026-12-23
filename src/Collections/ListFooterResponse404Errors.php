<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListFooterResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class ListFooterResponse404Errors extends TypedCollection
{
    protected ListFooterResponse404ErrorsItem $type;
}
