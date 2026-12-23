<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Post\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class CreateEventWebhookResponse400Errors extends TypedCollection
{
    protected Item $type;
}
