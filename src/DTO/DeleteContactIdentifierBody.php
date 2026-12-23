<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IdentifierType;

final class DeleteContactIdentifierBody extends DTO
{
    #[Required]
    public IdentifierType $identifier_type;

    #[Required]
    public string $identifier_value;
}
