<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\SinglesendResponse\Warnings;
use \SendGridSDK\DTOs\SinglesendResponse\{EmailConfig, SendTo};
use \SendGridSDK\Enums\McSinglesendsStatus2;

final class SinglesendResponse extends DTO
{
    #[Length(max: 10)]
    public Strings $categories;

    public string $created_at;

    public EmailConfig $email_config;

    public string $id;

    #[Length(min: 1, max: 100)]
    public string $name;

    public ?string $send_at;

    public SendTo $send_to;

    public McSinglesendsStatus2 $status;

    public string $updated_at;

    public Warnings $warnings;
}
