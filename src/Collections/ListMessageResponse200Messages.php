<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMessageResponse200MessagesItem;
use \TypedArray\TypedCollection;

final class ListMessageResponse200Messages extends TypedCollection
{
    protected ListMessageResponse200MessagesItem $type;
}
