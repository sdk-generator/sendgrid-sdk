<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Result\Item\Segments\Item;
use \TypedArray\TypedCollection;

final class ListExportContactResponse200ResultItemSegments extends TypedCollection
{
    protected Item $type;
}
