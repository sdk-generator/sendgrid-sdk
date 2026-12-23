<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\EmailLogsMessage;
use \TypedArray\TypedCollection;

final class EmailLogsGetMessagesByFilterResponseMessages extends TypedCollection
{
    protected EmailLogsMessage $type;
}
