<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ExportContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ExportContactResponse500Errors extends TypedCollection
{
    protected ExportContactResponse500ErrorsItem $type;
}
