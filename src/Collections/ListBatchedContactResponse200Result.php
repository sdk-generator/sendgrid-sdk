<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactDetails3;
use \TypedArray\TypedCollection;

final class ListBatchedContactResponse200Result extends TypedCollection
{
    protected ContactDetails3 $type;
}
