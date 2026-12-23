<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetExportContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetExportContactResponse500Errors extends TypedCollection
{
    protected GetExportContactResponse500ErrorsItem $type;
}
