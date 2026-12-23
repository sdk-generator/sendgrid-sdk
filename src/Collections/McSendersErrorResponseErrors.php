<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McSendersErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class McSendersErrorResponseErrors extends TypedCollection
{
    protected McSendersErrorResponseErrorsItem $type;
}
