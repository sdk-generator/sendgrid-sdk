<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{PostSsoTeammatesRequestSubuserAccess, Strings};
use \SendGridSDK\Enums\Persona;

final class PostSsoTeammatesRequest extends DTO
{
    #[Required]
    public string $email;

    #[Required]
    public string $first_name;

    public bool $has_restricted_subuser_access;

    public bool $is_admin;

    #[Required]
    public string $last_name;

    public Persona $persona;

    public Strings $scopes;

    public PostSsoTeammatesRequestSubuserAccess $subuser_access;
}
