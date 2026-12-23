<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\EventWebhookSignedResponse;
use \TypedArray\TypedCollection;

final class EventWebhookAllResponseWebhooks extends TypedCollection
{
    protected EventWebhookSignedResponse $type;
}
