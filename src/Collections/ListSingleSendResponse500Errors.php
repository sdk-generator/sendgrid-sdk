<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListSingleSendResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListSingleSendResponse500Errors extends TypedCollection
{
    protected ListSingleSendResponse500ErrorsItem $type;
}
