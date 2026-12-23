<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\ById\Get;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\{ContactDetails, SelfMetadata};

final class Response200 extends DTO
{
    public SelfMetadata $_metadata;

    public int $contact_count;

    public ContactDetails $contact_sample;

    #[Length(min: 36, max: 36)]
    public string $id;

    public string $name;
}
