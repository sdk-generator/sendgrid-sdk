<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ParseSetting;
use \TypedArray\TypedCollection;

final class ParseSettingArray extends TypedCollection
{
    protected ParseSetting $type;
}
