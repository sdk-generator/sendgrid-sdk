<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\NullableMixeds;

final class Response201 extends DTO
{
    public string $email;

    public bool $is_admin;

    public NullableMixeds $scopes;

    public string $token;
}
