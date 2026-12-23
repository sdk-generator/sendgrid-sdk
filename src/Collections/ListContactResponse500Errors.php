<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListContactResponse500Errors extends TypedCollection
{
    protected ListContactResponse500ErrorsItem $type;
}
