<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetContactByIdentifiersResponse500Errors;

final class Response500 extends DTO
{
    public GetContactByIdentifiersResponse500Errors $errors;
}
