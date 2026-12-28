<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\WebhooksErrorResponse;

use \SendGridSDK\DTOs\WebhooksErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
