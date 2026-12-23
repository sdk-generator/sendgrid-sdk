<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ValueMap;

final class Response200 extends DTO
{
    public ValueMap $result;
}
