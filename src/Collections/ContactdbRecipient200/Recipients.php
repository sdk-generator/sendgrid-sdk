<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ContactdbRecipient200;

use \SendGridSDK\DTOs\ContactdbRecipient200\Recipients\Item;
use \TypedArray\TypedCollection;

final class Recipients extends TypedCollection
{
    protected Item $type;
}
