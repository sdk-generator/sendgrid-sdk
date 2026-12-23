<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class ResendVerifiedSenderResponse400Errors extends TypedCollection
{
    protected Item $type;
}
