<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\FieldDefinitions\ByCustomFieldId\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CustomFieldsErrorArray;

final class Response404 extends DTO
{
    #[Required]
    public CustomFieldsErrorArray $errors;
}
