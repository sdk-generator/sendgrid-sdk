<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\Sender\{From, ReplyTo};

final class Sender extends DTO
{
    #[Required]
    public string $address;

    public string $address_2;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    #[Required]
    public int $created_at;

    #[Required]
    public From $from;

    #[Required]
    public int $id;

    #[Required]
    public bool $locked;

    #[Required]
    public string $nickname;

    #[Required]
    public ReplyTo $reply_to;

    public string $state;

    #[Required]
    public int $updated_at;

    #[Required]
    public bool $verified;

    public string $zip;
}
