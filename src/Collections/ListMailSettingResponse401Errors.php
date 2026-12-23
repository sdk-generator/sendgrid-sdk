<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse401Errors extends TypedCollection
{
    protected ListMailSettingResponse401ErrorsItem $type;
}
