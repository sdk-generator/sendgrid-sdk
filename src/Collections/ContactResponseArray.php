<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactResponse;
use \TypedArray\TypedCollection;

final class ContactResponseArray extends TypedCollection
{
    protected ContactResponse $type;
}
