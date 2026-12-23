<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ParseSetting;
use \TypedArray\TypedCollection;

final class ListParseSettingResponse200Result extends TypedCollection
{
    protected ParseSetting $type;
}
