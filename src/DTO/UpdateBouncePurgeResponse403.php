<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse403Errors;

final class UpdateBouncePurgeResponse403 extends DTO
{
    public UpdateBouncePurgeResponse403Errors $errors;
}
