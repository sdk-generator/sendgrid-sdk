<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SearchContactResponse500Errors;

final class Response500 extends DTO
{
    public SearchContactResponse500Errors $errors;
}
