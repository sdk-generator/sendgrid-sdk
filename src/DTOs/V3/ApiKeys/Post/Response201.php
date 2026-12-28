<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response201 extends DTO
{
    public string $api_key;

    public string $api_key_id;

    public string $name;

    public Strings $scopes;
}
