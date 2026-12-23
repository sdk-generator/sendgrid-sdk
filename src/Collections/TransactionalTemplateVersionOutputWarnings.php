<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\TransactionalTemplateWarning;
use \TypedArray\TypedCollection;

final class TransactionalTemplateVersionOutputWarnings extends TypedCollection
{
    protected TransactionalTemplateWarning $type;
}
