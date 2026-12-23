<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSenderMcSendersBody extends DTO
{
    #[Required]
    public string $address;

    public string $address_2;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    #[Required]
    public CreateSenderMcSendersBodyFrom $from;

    #[Required]
    public string $nickname;

    #[Required]
    public CreateSenderMcSendersBodyReplyTo $reply_to;

    public string $state;

    public string $zip;
}
