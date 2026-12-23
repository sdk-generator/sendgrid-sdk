<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SenderIdRequest extends DTO
{
    public string $address;

    public string $address_2;

    public string $city;

    public string $country;

    public SenderIdRequestFrom $from;

    public string $nickname;

    public SenderIdRequestReplyTo $reply_to;

    public string $state;

    public string $zip;
}
