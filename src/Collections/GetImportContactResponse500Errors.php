<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetImportContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetImportContactResponse500Errors extends TypedCollection
{
    protected GetImportContactResponse500ErrorsItem $type;
}
