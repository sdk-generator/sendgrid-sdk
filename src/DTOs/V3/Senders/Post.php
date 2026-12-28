<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $address;

    public string $address_2;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    public stdClass $from;

    #[Required]
    public string $nickname;

    public stdClass $reply_to;

    public string $state;

    public string $zip;
}
