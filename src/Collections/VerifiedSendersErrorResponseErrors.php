<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\VerifiedSendersErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class VerifiedSendersErrorResponseErrors extends TypedCollection
{
    protected VerifiedSendersErrorResponseErrorsItem $type;
}
