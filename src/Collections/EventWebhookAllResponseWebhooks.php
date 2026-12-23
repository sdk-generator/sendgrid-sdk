<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\EventWebhookSignedResponse;
use \TypedArray\TypedCollection;

final class EventWebhookAllResponseWebhooks extends TypedCollection
{
    protected EventWebhookSignedResponse $type;
}
