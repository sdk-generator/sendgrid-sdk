<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\TransactionalTemplateWarning;
use \TypedArray\TypedCollection;

final class TransactionalTemplateWarningArray extends TypedCollection
{
    protected TransactionalTemplateWarning $type;
}
