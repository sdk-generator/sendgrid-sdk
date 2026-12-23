<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse401Errors;

final class UpdateBouncePurgeResponse401 extends DTO
{
    public UpdateBouncePurgeResponse401Errors $errors;
}
