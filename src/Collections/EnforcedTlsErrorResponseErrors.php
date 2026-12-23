<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\EnforcedTlsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class EnforcedTlsErrorResponseErrors extends TypedCollection
{
    protected EnforcedTlsErrorResponseErrorsItem $type;
}
