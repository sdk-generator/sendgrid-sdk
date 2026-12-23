<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbRecipient200;
use \TypedArray\TypedCollection;

final class ListRecipientForSegmentResponse200Recipients extends TypedCollection
{
    protected ContactdbRecipient200 $type;
}
