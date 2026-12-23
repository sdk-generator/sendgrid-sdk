<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateEventWebhookResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateEventWebhookResponse400Errors extends TypedCollection
{
    protected UpdateEventWebhookResponse400ErrorsItem $type;
}
