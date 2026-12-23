<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateBouncePurgeResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateBouncePurgeResponse400Errors extends TypedCollection
{
    protected UpdateBouncePurgeResponse400ErrorsItem $type;
}
