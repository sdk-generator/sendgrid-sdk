<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateSingleSendResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateSingleSendResponse400Errors extends TypedCollection
{
    protected CreateSingleSendResponse400ErrorsItem $type;
}
