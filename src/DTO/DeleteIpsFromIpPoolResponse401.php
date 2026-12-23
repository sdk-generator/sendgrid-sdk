<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIpsFromIpPoolResponse401Errors;

final class DeleteIpsFromIpPoolResponse401 extends DTO
{
    public DeleteIpsFromIpPoolResponse401Errors $errors;
}
