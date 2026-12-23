<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VerifiedSenderRequest extends DTO
{
    #[Length(max: 100)]
    public string $address;

    #[Length(max: 100)]
    public string $address2;

    #[Length(max: 150)]
    public string $city;

    #[Length(max: 100)]
    public string $country;

    #[Required, Length(max: 256)]
    public string $from_email;

    #[Length(max: 256)]
    public string $from_name;

    #[Required, Length(max: 100)]
    public string $nickname;

    #[Required, Length(max: 256)]
    public string $reply_to;

    #[Length(max: 256)]
    public string $reply_to_name;

    #[Length(max: 2)]
    public string $state;

    #[Length(max: 10)]
    public string $zip;
}
