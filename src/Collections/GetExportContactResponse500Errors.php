<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\ById\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetExportContactResponse500Errors extends TypedCollection
{
    protected Item $type;
}
