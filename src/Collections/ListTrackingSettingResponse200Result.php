<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListTrackingSettingResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListTrackingSettingResponse200Result extends TypedCollection
{
    protected ListTrackingSettingResponse200ResultItem $type;
}
