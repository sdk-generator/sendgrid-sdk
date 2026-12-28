<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IdentifierType;

final class Delete extends DTO
{
    #[Required]
    public IdentifierType $identifier_type;

    #[Required]
    public string $identifier_value;
}
