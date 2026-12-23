<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AutmoationsLinkStatsResponseResultsItem;
use \TypedArray\TypedCollection;

final class AutmoationsLinkStatsResponseResults extends TypedCollection
{
    protected AutmoationsLinkStatsResponseResultsItem $type;
}
