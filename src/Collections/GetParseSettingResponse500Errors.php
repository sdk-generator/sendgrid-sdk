<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetParseSettingResponse500Errors extends TypedCollection
{
    protected Item $type;
}
