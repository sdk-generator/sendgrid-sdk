<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListScopeResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListScopeResponse401Errors extends TypedCollection
{
    protected ListScopeResponse401ErrorsItem $type;
}
