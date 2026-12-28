<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Senders;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Marketing\Senders\Post\{From, ReplyTo};

final class Post extends DTO
{
    #[Required]
    public string $address;

    public string $address_2;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    #[Required]
    public From $from;

    #[Required]
    public string $nickname;

    #[Required]
    public ReplyTo $reply_to;

    public string $state;

    public string $zip;
}
