<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AlertsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class AlertsErrorResponseErrors extends TypedCollection
{
    protected AlertsErrorResponseErrorsItem $type;
}
