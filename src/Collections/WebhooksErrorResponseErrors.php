<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\WebhooksErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class WebhooksErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
