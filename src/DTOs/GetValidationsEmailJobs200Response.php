<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetValidationsEmailJobs200Response\Result;

final class GetValidationsEmailJobs200Response extends DTO
{
    public Result $result;
}
