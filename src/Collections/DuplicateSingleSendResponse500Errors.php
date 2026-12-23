<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DuplicateSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DuplicateSingleSendResponse500Errors extends TypedCollection
{
    protected DuplicateSingleSendResponse500ErrorsItem $type;
}
