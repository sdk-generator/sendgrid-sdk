<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse404Errors;

final class UpdateBouncePurgeResponse404 extends DTO
{
    public UpdateBouncePurgeResponse404Errors $errors;
}
