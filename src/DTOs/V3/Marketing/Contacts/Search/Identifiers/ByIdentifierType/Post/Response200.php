<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType\Post\Response200\Result;

final class Response200 extends DTO
{
    public Result $result;
}
