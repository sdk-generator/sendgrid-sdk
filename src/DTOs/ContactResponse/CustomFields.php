<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ContactResponse;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CustomFields extends DTO
{
    #[Length(min: 0)]
    public string $custom_field_name1;

    #[Length(min: 0)]
    public string $custom_field_name2;
}
