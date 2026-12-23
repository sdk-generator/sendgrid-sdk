<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse400Errors;

final class Response400 extends DTO
{
    public SearchContactResponse400Errors $errors;
}
