<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ScheduledSendsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class ScheduledSendsErrorResponseErrors extends TypedCollection
{
    protected ScheduledSendsErrorResponseErrorsItem $type;
}
