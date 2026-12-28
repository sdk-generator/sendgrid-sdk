<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AccountProvisioningProfile extends DTO
{
    public string $company_name;

    public string $company_website;

    public string $email;

    public string $first_name;

    public string $last_name;

    public string $phone;

    public string $timezone;
}
