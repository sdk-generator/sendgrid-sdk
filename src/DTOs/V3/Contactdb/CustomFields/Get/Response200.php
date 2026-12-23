<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\CustomFields\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCustomFieldResponse200CustomFields;

final class Response200 extends DTO
{
    #[Required]
    public ListCustomFieldResponse200CustomFields $custom_fields;
}
