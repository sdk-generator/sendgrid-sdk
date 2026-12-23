<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbRecipient200\Recipients\Item;
use \TypedArray\TypedCollection;

final class ContactdbRecipient200Recipients extends TypedCollection
{
    protected Item $type;
}
