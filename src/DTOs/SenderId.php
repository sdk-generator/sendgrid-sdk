<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\SenderId\{From, ReplyTo};

final class SenderId extends DTO
{
    #[Required]
    public string $address;

    public string $address_2;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    public int $created_at;

    public From $from;

    public int $id;

    public bool $locked;

    #[Required]
    public string $nickname;

    public ReplyTo $reply_to;

    public string $state;

    public int $updated_at;

    public bool $verified;

    public string $zip;
}
