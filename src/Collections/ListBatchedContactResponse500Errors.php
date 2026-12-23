<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListBatchedContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListBatchedContactResponse500Errors extends TypedCollection
{
    protected ListBatchedContactResponse500ErrorsItem $type;
}
