<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CustomFieldsError;
use \TypedArray\TypedCollection;

final class UpdateFieldDefinitionResponse400Errors extends TypedCollection
{
    protected CustomFieldsError $type;
}
