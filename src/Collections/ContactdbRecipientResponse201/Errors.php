<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ContactdbRecipientResponse201;

use \SendGridSDK\DTOs\ContactdbRecipientResponse201\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
