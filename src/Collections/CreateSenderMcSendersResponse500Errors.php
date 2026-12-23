<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateSenderMcSendersResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateSenderMcSendersResponse500Errors extends TypedCollection
{
    protected CreateSenderMcSendersResponse500ErrorsItem $type;
}
