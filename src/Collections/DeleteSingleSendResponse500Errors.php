<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteSingleSendResponse500Errors extends TypedCollection
{
    protected DeleteSingleSendResponse500ErrorsItem $type;
}
