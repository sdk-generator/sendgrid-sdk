<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{SinglesendResponseWarnings, Strings};
use \SendGridSDK\DTOs\SinglesendResponse\{EmailConfig, SendTo};
use \SendGridSDK\Enums\McSinglesendsStatus2;

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class SinglesendResponse extends DTO
{
    #[Items(max: 10)]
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

    public SinglesendResponseWarnings $warnings;
}
