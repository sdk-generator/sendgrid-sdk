<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CustomFieldDefinitionsResponse;
use \TypedArray\TypedCollection;

final class ListFieldDefinitionResponse200CustomFields extends TypedCollection
{
    protected CustomFieldDefinitionsResponse $type;
}
