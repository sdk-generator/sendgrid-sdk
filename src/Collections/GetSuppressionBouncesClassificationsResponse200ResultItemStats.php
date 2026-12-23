<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetSuppressionBouncesClassificationsResponse200ResultItemStatsItem;
use \TypedArray\TypedCollection;

final class GetSuppressionBouncesClassificationsResponse200ResultItemStats extends TypedCollection
{
    protected GetSuppressionBouncesClassificationsResponse200ResultItemStatsItem $type;
}
