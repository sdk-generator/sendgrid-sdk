<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Length, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{SinglesendResponseWarnings, Strings};
use \SendGridSDK\Enums\McSinglesendsItems;

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class SinglesendResponse extends DTO
{
    #[Items(max: 10)]
    public Strings $categories;

    public string $created_at;

    public SinglesendResponseEmailConfig $email_config;

    public string $id;

    #[Length(min: 1, max: 100)]
    public string $name;

    public ?string $send_at;

    public SinglesendResponseSendTo $send_to;

    public McSinglesendsItems $status;

    public string $updated_at;

    public SinglesendResponseWarnings $warnings;
}
