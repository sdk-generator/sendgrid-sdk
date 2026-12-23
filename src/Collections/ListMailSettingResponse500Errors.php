<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse500Errors extends TypedCollection
{
    protected ListMailSettingResponse500ErrorsItem $type;
}
