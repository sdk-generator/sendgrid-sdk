<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ImportContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ImportContactResponse500Errors extends TypedCollection
{
    protected ImportContactResponse500ErrorsItem $type;
}
