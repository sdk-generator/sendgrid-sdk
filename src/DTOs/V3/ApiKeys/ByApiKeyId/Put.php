<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Put extends DTO
{
    #[Required]
    public string $name;

    public Strings $scopes;
}
