<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetParseSettingResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetParseSettingResponse500Errors extends TypedCollection
{
    protected GetParseSettingResponse500ErrorsItem $type;
}
