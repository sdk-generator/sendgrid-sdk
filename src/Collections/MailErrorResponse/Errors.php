<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\MailErrorResponse;

use \SendGridSDK\DTOs\MailErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
