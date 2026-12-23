<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactDetails3;
use \TypedArray\TypedCollection;

final class ListContactResponse200Result extends TypedCollection
{
    protected ContactDetails3 $type;
}
