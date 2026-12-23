<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\RequestCsvResponse429ErrorsItem;
use \TypedArray\TypedCollection;

final class RequestCsvResponse429Errors extends TypedCollection
{
    protected RequestCsvResponse429ErrorsItem $type;
}
