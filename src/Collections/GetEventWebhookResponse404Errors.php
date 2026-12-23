<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class GetEventWebhookResponse404Errors extends TypedCollection
{
    protected Item $type;
}
