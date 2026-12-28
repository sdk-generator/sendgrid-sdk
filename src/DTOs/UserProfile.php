<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UserProfile extends DTO
{
    public string $address;

    public string $address2;

    public string $city;

    public string $company;

    public string $country;

    public string $first_name;

    public string $last_name;

    public string $phone;

    public string $state;

    public string $website;

    public string $zip;
}
