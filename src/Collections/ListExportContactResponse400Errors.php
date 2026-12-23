<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListExportContactResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListExportContactResponse400Errors extends TypedCollection
{
    protected ListExportContactResponse400ErrorsItem $type;
}
