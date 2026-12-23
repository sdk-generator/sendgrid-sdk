<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Result\Item\Segments\Item;
use \TypedArray\TypedCollection;

final class ListExportRecipientResponse200ResultItemSegments extends TypedCollection
{
    protected Item $type;
}
