<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetSuppressionBouncesClassificationsResponse200ResultItem;
use \TypedArray\TypedCollection;

final class GetSuppressionBouncesClassificationsResponse200Result extends TypedCollection
{
    protected GetSuppressionBouncesClassificationsResponse200ResultItem $type;
}
