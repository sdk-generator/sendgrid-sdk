<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response200\Result\Item;
use \TypedArray\TypedMap;

final class GetContactByIdentifiersResponse200Result extends TypedMap
{
    protected Item $type;
}
