<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ReservedFieldDefinitionsResponseItem;
use \TypedArray\TypedCollection;

final class ReservedFieldDefinitionsResponse extends TypedCollection
{
    protected ReservedFieldDefinitionsResponseItem $type;
}
