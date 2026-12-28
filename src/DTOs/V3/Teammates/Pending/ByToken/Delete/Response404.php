<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Teammates\Pending\ByToken\Delete\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
