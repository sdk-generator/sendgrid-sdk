<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListCustomFieldResponse200CustomFields;

final class ListCustomFieldResponse200 extends DTO
{
    #[Required]
    public ListCustomFieldResponse200CustomFields $custom_fields;
}
