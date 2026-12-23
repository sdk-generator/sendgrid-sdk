<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse200Result;

final class SearchContactResponse200 extends DTO
{
    public SelfMetadata $_metadata;

    #[Required]
    public float $contact_count;

    public SearchContactResponse200Result $result;
}
