<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListFooterResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListFooterResponse401Errors extends TypedCollection
{
    protected ListFooterResponse401ErrorsItem $type;
}
