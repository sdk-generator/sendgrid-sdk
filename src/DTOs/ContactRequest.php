<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\ContactRequest\CustomFields;

final class ContactRequest extends DTO
{
    #[Length(max: 100)]
    public string $address_line_1;

    #[Length(max: 100)]
    public string $address_line_2;

    #[Items(min: 0, max: 5)]
    public Strings $alternate_emails;

    #[Length(max: 254)]
    public string $anonymous_id;

    #[Length(max: 60)]
    public string $city;

    #[Length(max: 50)]
    public string $country;

    public CustomFields $custom_fields;

    #[Length(max: 254)]
    public string $email;

    #[Length(max: 254)]
    public string $external_id;

    #[Length(max: 50)]
    public string $first_name;

    #[Length(max: 50)]
    public string $last_name;

    public string $phone_number_id;

    public string $postal_code;

    #[Length(max: 50)]
    public string $state_province_region;
}
