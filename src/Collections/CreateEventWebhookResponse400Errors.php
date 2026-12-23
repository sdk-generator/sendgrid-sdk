<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateEventWebhookResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateEventWebhookResponse400Errors extends TypedCollection
{
    protected CreateEventWebhookResponse400ErrorsItem $type;
}
