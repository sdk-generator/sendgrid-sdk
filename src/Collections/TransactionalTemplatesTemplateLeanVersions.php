<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\TransactionalTemplatesVersionOutputLean;
use \TypedArray\TypedCollection;

final class TransactionalTemplatesTemplateLeanVersions extends TypedCollection
{
    protected TransactionalTemplatesVersionOutputLean $type;
}
