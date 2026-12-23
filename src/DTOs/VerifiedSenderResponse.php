<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VerifiedSenderResponse extends DTO
{
    public string $address;

    public string $address2;

    public string $city;

    public string $country;

    public string $from_email;

    public string $from_name;

    public int $id;

    public bool $locked;

    public string $nickname;

    public string $reply_to;

    public string $reply_to_name;

    public string $state;

    public bool $verified;

    public string $zip;
}
