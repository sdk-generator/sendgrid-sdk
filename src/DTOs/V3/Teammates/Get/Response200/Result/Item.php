<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\UserType;

final class Item extends DTO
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

    public string $state;

    public UserType $user_type;

    public string $username;

    public string $website;

    public string $zip;
}
