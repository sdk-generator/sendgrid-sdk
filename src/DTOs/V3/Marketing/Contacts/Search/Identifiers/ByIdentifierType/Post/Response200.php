<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactByIdentifiersResponse200Result;

final class Response200 extends DTO
{
    public GetContactByIdentifiersResponse200Result $result;
}
