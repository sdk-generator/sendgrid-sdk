<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendsResponse404Errors;

final class Response404 extends DTO
{
    public DeleteSingleSendsResponse404Errors $errors;
}
