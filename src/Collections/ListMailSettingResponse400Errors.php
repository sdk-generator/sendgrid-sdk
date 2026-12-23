<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListMailSettingResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse400Errors extends TypedCollection
{
    protected ListMailSettingResponse400ErrorsItem $type;
}
