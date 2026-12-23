<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetEventWebhookResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class GetEventWebhookResponse404Errors extends TypedCollection
{
    protected GetEventWebhookResponse404ErrorsItem $type;
}
