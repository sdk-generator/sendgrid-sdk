<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ContactDetails extends DTO
{
    public SelfMetadata $_metadata;

    public string $address_line_1;

    public string $address_line_2;

    public ?Strings $alternate_emails;

    public string $anonymous_id;

    public string $city;

    public string $country;

    #[Required]
    public string $created_at;

    public stdClass $custom_fields;

    public string $email;

    public string $external_id;

    public string $facebook;

    public string $first_name;

    #[Required, Length(min: 36, max: 36)]
    public string $id;

    public string $last_name;

    public string $line;

    #[Required]
    public Strings $list_ids;

    public string $phone_number;

    public string $phone_number_id;

    public string $postal_code;

    public Strings $segment_ids;

    public string $state_province_region;

    public string $unique_name;

    #[Required]
    public string $updated_at;

    public string $whatsapp;
}
