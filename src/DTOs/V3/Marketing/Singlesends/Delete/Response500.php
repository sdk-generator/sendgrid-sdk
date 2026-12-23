<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendsResponse500Errors;

final class Response500 extends DTO
{
    public DeleteSingleSendsResponse500Errors $errors;
}
