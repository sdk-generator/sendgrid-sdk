<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\WebhooksErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class WebhooksErrorResponseErrors extends TypedCollection
{
    protected WebhooksErrorResponseErrorsItem $type;
}
