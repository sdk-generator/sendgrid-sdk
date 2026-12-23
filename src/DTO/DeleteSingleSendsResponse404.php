<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendsResponse404Errors;

final class DeleteSingleSendsResponse404 extends DTO
{
    public DeleteSingleSendsResponse404Errors $errors;
}
