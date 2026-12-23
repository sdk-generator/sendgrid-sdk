<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\TrackingSettings\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListTrackingSettingResponse200Result extends TypedCollection
{
    protected Item $type;
}
