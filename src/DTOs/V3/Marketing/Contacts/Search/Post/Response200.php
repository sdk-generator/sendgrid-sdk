<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse200Result;
use \SendGridSDK\DTOs\SelfMetadata;

final class Response200 extends DTO
{
    public SelfMetadata $_metadata;

    #[Required]
    public float $contact_count;

    public SearchContactResponse200Result $result;
}
