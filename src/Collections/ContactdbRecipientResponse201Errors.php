<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbRecipientResponse201\Errors\Item;
use \TypedArray\TypedCollection;

final class ContactdbRecipientResponse201Errors extends TypedCollection
{
    protected Item $type;
}
