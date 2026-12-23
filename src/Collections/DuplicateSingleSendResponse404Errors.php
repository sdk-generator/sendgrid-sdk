<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DuplicateSingleSendResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class DuplicateSingleSendResponse404Errors extends TypedCollection
{
    protected DuplicateSingleSendResponse404ErrorsItem $type;
}
