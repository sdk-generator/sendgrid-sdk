<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CustomFieldDefinitionsResponse;
use \TypedArray\TypedCollection;

final class CustomFieldDefinitionsResponseArray extends TypedCollection
{
    protected CustomFieldDefinitionsResponse $type;
}
