<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class ResetSenderVerificationResponse404Errors extends TypedCollection
{
    protected Item $type;
}
