<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetMessageResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class GetMessageResponse400Errors extends TypedCollection
{
    protected GetMessageResponse400ErrorsItem $type;
}
