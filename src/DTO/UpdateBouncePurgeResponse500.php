<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse500Errors;

final class UpdateBouncePurgeResponse500 extends DTO
{
    public UpdateBouncePurgeResponse500Errors $errors;
}
