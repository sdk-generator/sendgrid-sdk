<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response200;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response200\Result\Item;
use \TypedArray\TypedMap;

final class Result extends TypedMap
{
    protected Item $type;
}
