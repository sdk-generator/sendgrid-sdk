<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactRequest;
use \TypedArray\TypedCollection;

final class UpdateContactBodyContacts extends TypedCollection
{
    protected ContactRequest $type;
}
