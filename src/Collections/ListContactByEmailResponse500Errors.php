<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListContactByEmailResponse500Errors extends TypedCollection
{
    protected Item $type;
}
