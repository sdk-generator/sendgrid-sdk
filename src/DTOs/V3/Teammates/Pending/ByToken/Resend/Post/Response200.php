<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Resend\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    public string $email;

    public bool $is_admin;

    public Strings $scopes;

    public string $token;
}
