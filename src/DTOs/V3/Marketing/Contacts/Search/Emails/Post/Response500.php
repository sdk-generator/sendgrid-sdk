<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Marketing\Contacts\Search\Emails\Post\Response500\Errors;

final class Response500 extends DTO
{
    public Errors $errors;
}
