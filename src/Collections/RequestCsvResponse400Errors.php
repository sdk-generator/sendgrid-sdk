<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\RequestCsvResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class RequestCsvResponse400Errors extends TypedCollection
{
    protected RequestCsvResponse400ErrorsItem $type;
}
