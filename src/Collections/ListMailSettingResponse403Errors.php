<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse403Errors extends TypedCollection
{
    protected ListMailSettingResponse403ErrorsItem $type;
}
