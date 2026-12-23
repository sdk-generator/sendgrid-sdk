<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Result\Item\Lists\Item;
use \TypedArray\TypedCollection;

final class ListExportContactResponse200ResultItemLists extends TypedCollection
{
    protected Item $type;
}
