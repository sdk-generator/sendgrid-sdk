<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McListsInUseResource;
use \TypedArray\TypedCollection;

final class McListsInUseResourceArray extends TypedCollection
{
    protected McListsInUseResource $type;
}
