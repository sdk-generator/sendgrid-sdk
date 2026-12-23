<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Result\Item\Lists\Item;
use \TypedArray\TypedCollection;

final class ListExportRecipientResponse200ResultItemLists extends TypedCollection
{
    protected Item $type;
}
