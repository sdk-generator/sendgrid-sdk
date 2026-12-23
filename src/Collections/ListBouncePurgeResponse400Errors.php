<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListBouncePurgeResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListBouncePurgeResponse400Errors extends TypedCollection
{
    protected ListBouncePurgeResponse400ErrorsItem $type;
}
