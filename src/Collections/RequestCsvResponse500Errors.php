<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\RequestCsvResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class RequestCsvResponse500Errors extends TypedCollection
{
    protected RequestCsvResponse500ErrorsItem $type;
}
