<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\MailErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class MailErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
