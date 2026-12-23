<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListExportRecipientResponse200ResultItemListsItem;
use \TypedArray\TypedCollection;

final class ListExportRecipientResponse200ResultItemLists extends TypedCollection
{
    protected ListExportRecipientResponse200ResultItemListsItem $type;
}
