<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class CreateApiKeyResponse201 extends DTO
{
    public string $api_key;

    public string $api_key_id;

    public string $name;

    public Strings $scopes;
}
