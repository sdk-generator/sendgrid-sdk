<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateSingleSendResponse500Errors extends TypedCollection
{
    protected CreateSingleSendResponse500ErrorsItem $type;
}
