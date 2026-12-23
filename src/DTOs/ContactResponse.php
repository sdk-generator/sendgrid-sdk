<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\ContactResponse\CustomFields;

#[Schema('{"properties":{"alternate_emails":{"uniqueItems":true},"list_ids":{"uniqueItems":true},"segment_ids":{"uniqueItems":true}}}')]
final class ContactResponse extends DTO
{
    #[Required, Length(min: 0)]
    public string $address_line_1;

    #[Required, Length(min: 0)]
    public string $address_line_2;

    #[Required, Items(min: 0)]
    public Strings $alternate_emails;

    #[Length(max: 254)]
    public string $anonymous_id;

    #[Required, Pattern('^[a-zA-Z\\x{0080}-\\x{024F}\\s\\/\\-\\)\\(\\`\\.\\"\\\']+$'), Length(min: 0)]
    public string $city;

    #[Required, Length(min: 0)]
    public string $country;

    #[Required]
    public CustomFields $custom_fields;

    #[Length(min: 3, max: 254)]
    public string $email;

    #[Length(max: 254)]
    public string $external_id;

    #[Required, Length(min: 1)]
    public string $first_name;

    #[Required, Pattern('[a-fA-F0-9]{8}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{12}'), Length(max: 36)]
    public string $id;

    #[Required, Length(min: 1)]
    public string $last_name;

    public Strings $list_ids;

    public string $phone_number_id;

    #[Required]
    public int $postal_code;

    public Strings $segment_ids;

    #[Required, Length(min: 0)]
    public string $state_province_region;
}
