<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetContactByIdentifiersResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetContactByIdentifiersResponse500Errors extends TypedCollection
{
    protected GetContactByIdentifiersResponse500ErrorsItem $type;
}
