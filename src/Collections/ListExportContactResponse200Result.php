<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListExportContactResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListExportContactResponse200Result extends TypedCollection
{
    protected ListExportContactResponse200ResultItem $type;
}
