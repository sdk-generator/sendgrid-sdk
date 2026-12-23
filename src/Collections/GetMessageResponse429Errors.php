<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetMessageResponse429ErrorsItem;
use \TypedArray\TypedCollection;

final class GetMessageResponse429Errors extends TypedCollection
{
    protected GetMessageResponse429ErrorsItem $type;
}
