<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CustomFieldsErrorArray;

final class Response400 extends DTO
{
    #[Required]
    public CustomFieldsErrorArray $errors;
}
