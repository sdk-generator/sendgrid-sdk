<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\User\Webhooks\Event\Settings\Signed\ById\Patch\Response404;

use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Patch\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
