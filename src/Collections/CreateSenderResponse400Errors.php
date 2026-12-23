<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateSenderResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateSenderResponse400Errors extends TypedCollection
{
    protected CreateSenderResponse400ErrorsItem $type;
}
