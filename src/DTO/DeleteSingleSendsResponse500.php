<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendsResponse500Errors;

final class DeleteSingleSendsResponse500 extends DTO
{
    public DeleteSingleSendsResponse500Errors $errors;
}
