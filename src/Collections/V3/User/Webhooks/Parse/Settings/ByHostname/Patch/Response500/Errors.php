<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500;

use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
