<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListFooterResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class ListFooterResponse403Errors extends TypedCollection
{
    protected ListFooterResponse403ErrorsItem $type;
}
