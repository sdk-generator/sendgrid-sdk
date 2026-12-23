<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetContactResponse500Errors extends TypedCollection
{
    protected GetContactResponse500ErrorsItem $type;
}
