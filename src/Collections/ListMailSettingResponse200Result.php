<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse200ResultItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse200Result extends TypedCollection
{
    protected ListMailSettingResponse200ResultItem $type;
}
