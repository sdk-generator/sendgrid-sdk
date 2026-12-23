<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\TransactionalTemplatesVersionOutputLean;
use \TypedArray\TypedCollection;

final class TransactionalTemplateVersions extends TypedCollection
{
    protected TransactionalTemplatesVersionOutputLean $type;
}
