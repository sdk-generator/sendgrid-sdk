<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMessageResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMessageResponse400Errors extends TypedCollection
{
    protected ListMessageResponse400ErrorsItem $type;
}
