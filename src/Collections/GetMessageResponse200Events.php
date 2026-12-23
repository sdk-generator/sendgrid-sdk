<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetMessageResponse200EventsItem;
use \TypedArray\TypedCollection;

final class GetMessageResponse200Events extends TypedCollection
{
    protected GetMessageResponse200EventsItem $type;
}
