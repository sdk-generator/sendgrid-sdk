<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactsError;
use \TypedArray\TypedCollection;

final class ImportContactResponse404Errors extends TypedCollection
{
    protected ContactsError $type;
}
