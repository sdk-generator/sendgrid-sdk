<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateParseSettingResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateParseSettingResponse500Errors extends TypedCollection
{
    protected CreateParseSettingResponse500ErrorsItem $type;
}
