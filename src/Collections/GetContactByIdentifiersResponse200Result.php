<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetContactByIdentifiersResponse200ResultItem;
use \TypedArray\TypedMap;

final class GetContactByIdentifiersResponse200Result extends TypedMap
{
    protected GetContactByIdentifiersResponse200ResultItem $type;
}
