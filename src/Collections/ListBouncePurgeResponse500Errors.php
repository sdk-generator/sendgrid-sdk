<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListBouncePurgeResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListBouncePurgeResponse500Errors extends TypedCollection
{
    protected ListBouncePurgeResponse500ErrorsItem $type;
}
