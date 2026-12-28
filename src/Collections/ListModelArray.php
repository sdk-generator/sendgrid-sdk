<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ListModel;
use \TypedArray\TypedCollection;

final class ListModelArray extends TypedCollection
{
    protected ListModel $type;
}
