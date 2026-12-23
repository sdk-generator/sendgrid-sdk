<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMessageResponse429ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMessageResponse429Errors extends TypedCollection
{
    protected ListMessageResponse429ErrorsItem $type;
}
