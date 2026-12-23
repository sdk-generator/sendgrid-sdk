<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetSingleSendResponse500Errors extends TypedCollection
{
    protected GetSingleSendResponse500ErrorsItem $type;
}
