<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetMessageResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class GetMessageResponse404Errors extends TypedCollection
{
    protected GetMessageResponse404ErrorsItem $type;
}
