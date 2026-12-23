<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ResendVerifiedSenderResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class ResendVerifiedSenderResponse404Errors extends TypedCollection
{
    protected ResendVerifiedSenderResponse404ErrorsItem $type;
}
