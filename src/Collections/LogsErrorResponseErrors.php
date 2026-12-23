<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\LogsError;
use \TypedArray\TypedCollection;

final class LogsErrorResponseErrors extends TypedCollection
{
    protected LogsError $type;
}
