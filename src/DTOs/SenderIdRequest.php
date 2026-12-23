<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\SenderIdRequest\{From, ReplyTo};

final class SenderIdRequest extends DTO
{
    public string $address;

    public string $address_2;

    public string $city;

    public string $country;

    public From $from;

    public string $nickname;

    public ReplyTo $reply_to;

    public string $state;

    public string $zip;
}
