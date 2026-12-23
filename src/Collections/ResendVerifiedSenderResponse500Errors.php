<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ResendVerifiedSenderResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ResendVerifiedSenderResponse500Errors extends TypedCollection
{
    protected ResendVerifiedSenderResponse500ErrorsItem $type;
}
