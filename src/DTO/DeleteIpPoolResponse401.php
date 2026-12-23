<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIpPoolResponse401Errors;

final class DeleteIpPoolResponse401 extends DTO
{
    public DeleteIpPoolResponse401Errors $errors;
}
