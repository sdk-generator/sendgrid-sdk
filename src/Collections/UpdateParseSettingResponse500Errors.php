<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateParseSettingResponse500Errors extends TypedCollection
{
    protected Item $type;
}
