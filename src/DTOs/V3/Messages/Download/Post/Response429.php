<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Messages\Download\Post\Response429\Errors;

final class Response429 extends DTO
{
    public Errors $errors;
}
