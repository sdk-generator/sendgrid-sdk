<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactByEmailResponse500Errors;

final class Response500 extends DTO
{
    public ListContactByEmailResponse500Errors $errors;
}
