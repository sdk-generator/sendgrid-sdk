<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class ListExportContactResponse400Errors extends TypedCollection
{
    protected Item $type;
}
