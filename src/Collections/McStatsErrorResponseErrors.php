<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McStatsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class McStatsErrorResponseErrors extends TypedCollection
{
    protected McStatsErrorResponseErrorsItem $type;
}
