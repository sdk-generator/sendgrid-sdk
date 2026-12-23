<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class CreateApiKeyBody extends DTO
{
    #[Required]
    public string $name;

    public Strings $scopes;
}
