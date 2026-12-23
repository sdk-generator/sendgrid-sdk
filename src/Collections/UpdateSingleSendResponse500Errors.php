<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateSingleSendResponse500Errors extends TypedCollection
{
    protected UpdateSingleSendResponse500ErrorsItem $type;
}
