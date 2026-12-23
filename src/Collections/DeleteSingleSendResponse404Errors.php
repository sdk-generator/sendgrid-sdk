<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteSingleSendResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteSingleSendResponse404Errors extends TypedCollection
{
    protected DeleteSingleSendResponse404ErrorsItem $type;
}
