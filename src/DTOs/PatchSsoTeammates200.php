<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{PatchSsoTeammates200SubuserAccess, Strings};
use \SendGridSDK\Enums\UserType;

final class PatchSsoTeammates200 extends DTO
{
    public string $address;

    public string $address2;

    public string $city;

    public string $company;

    public string $country;

    public string $email;

    public string $first_name;

    public bool $has_restricted_subuser_access;

    public bool $is_admin;

    public bool $is_sso;

    public string $last_name;

    public string $phone;

    public Strings $scopes;

    public string $state;

    public PatchSsoTeammates200SubuserAccess $subuser_access;

    public UserType $user_type;

    public string $username;

    public string $website;

    public string $zip;
}
