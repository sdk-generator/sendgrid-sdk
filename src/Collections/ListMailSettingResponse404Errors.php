<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse404Errors extends TypedCollection
{
    protected ListMailSettingResponse404ErrorsItem $type;
}
