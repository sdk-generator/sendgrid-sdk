<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SsoErrorResponseItem;
use \TypedArray\TypedCollection;

final class SsoErrorResponse extends TypedCollection
{
    protected SsoErrorResponseItem $type;
}
