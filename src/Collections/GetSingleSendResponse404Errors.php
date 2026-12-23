<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetSingleSendResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class GetSingleSendResponse404Errors extends TypedCollection
{
    protected GetSingleSendResponse404ErrorsItem $type;
}
