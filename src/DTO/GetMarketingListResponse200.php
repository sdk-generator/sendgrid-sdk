<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class GetMarketingListResponse200 extends DTO
{
    public SelfMetadata $_metadata;

    public int $contact_count;

    public ContactDetails $contact_sample;

    #[Length(min: 36, max: 36)]
    public string $id;

    public string $name;
}
