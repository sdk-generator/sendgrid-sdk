<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse400Errors;

final class UpdateBouncePurgeResponse400 extends DTO
{
    public UpdateBouncePurgeResponse400Errors $errors;
}
