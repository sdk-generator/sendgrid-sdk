<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class ResendVerifiedSenderResponse404Errors extends TypedCollection
{
    protected Item $type;
}
