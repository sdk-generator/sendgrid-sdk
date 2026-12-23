<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactsError;
use \TypedArray\TypedCollection;

final class GetExportContactResponse400Errors extends TypedCollection
{
    protected ContactsError $type;
}
