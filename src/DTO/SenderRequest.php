<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SenderRequest extends DTO
{
    public string $address;

    public string $address_2;

    public string $city;

    public string $country;

    public SenderRequestFrom $from;

    public string $nickname;

    public SenderRequestReplyTo $reply_to;

    public string $state;

    public string $zip;
}
