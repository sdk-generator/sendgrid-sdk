<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CustomFieldDefinitionsResponse;
use \TypedArray\TypedCollection;

final class ListFieldDefinitionResponse200CustomFields extends TypedCollection
{
    protected CustomFieldDefinitionsResponse $type;
}
