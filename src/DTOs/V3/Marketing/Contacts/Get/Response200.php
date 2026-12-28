<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactDetails3Array;
use \SendGridSDK\DTOs\SelfMetadata;

final class Response200 extends DTO
{
    public SelfMetadata $_metadata;

    public int $contact_count;

    public ContactDetails3Array $result;
}
