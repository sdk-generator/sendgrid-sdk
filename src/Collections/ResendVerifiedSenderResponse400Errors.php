<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ResendVerifiedSenderResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ResendVerifiedSenderResponse400Errors extends TypedCollection
{
    protected ResendVerifiedSenderResponse400ErrorsItem $type;
}
