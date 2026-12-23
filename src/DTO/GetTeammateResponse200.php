<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\NullableMixeds;
use \SendGridSDK\Enums\UserType1;

final class GetTeammateResponse200 extends DTO
{
    public string $address;

    public string $address2;

    public string $city;

    public string $country;

    public string $email;

    public string $first_name;

    public bool $is_admin;

    public string $last_name;

    public string $phone;

    public NullableMixeds $scopes;

    public string $state;

    public UserType1 $user_type;

    public string $username;

    public string $website;

    public string $zip;
}
