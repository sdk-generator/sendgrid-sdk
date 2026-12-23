<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Profile\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public string $address;

    public string $address2;

    #[Required]
    public string $city;

    #[Required]
    public string $company;

    #[Required]
    public string $country;

    #[Required]
    public string $first_name;

    #[Required]
    public string $last_name;

    #[Required]
    public string $phone;

    #[Required]
    public string $state;

    #[Required]
    public string $website;

    #[Required]
    public string $zip;
}
