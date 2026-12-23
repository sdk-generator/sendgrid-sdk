<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ScheduledSendStatus;
use \TypedArray\TypedCollection;

final class ListScheduledSendResponse200 extends TypedCollection
{
    protected ScheduledSendStatus $type;
}
