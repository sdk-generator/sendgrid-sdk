<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Contacts\ByContactId\Identifiers\Delete\Response500;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
