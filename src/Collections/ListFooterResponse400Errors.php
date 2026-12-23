<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListFooterResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListFooterResponse400Errors extends TypedCollection
{
    protected ListFooterResponse400ErrorsItem $type;
}
