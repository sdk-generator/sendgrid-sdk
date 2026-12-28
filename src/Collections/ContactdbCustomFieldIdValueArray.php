<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbCustomFieldIdValue;
use \TypedArray\TypedCollection;

final class ContactdbCustomFieldIdValueArray extends TypedCollection
{
    protected ContactdbCustomFieldIdValue $type;
}
