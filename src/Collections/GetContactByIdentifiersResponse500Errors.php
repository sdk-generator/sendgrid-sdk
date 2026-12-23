<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetContactByIdentifiersResponse500Errors extends TypedCollection
{
    protected Item $type;
}
