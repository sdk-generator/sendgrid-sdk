<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListExportRecipientResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListExportRecipientResponse200Result extends TypedCollection
{
    protected ListExportRecipientResponse200ResultItem $type;
}
