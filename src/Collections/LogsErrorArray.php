<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\LogsError;
use \TypedArray\TypedCollection;

final class LogsErrorArray extends TypedCollection
{
    protected LogsError $type;
}
