<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteContactIdentifierResponse500Errors extends TypedCollection
{
    protected Item $type;
}
