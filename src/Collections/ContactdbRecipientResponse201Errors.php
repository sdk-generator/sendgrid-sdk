<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbRecipientResponse201ErrorsItem;
use \TypedArray\TypedCollection;

final class ContactdbRecipientResponse201Errors extends TypedCollection
{
    protected ContactdbRecipientResponse201ErrorsItem $type;
}
