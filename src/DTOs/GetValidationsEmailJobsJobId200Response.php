<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\GetValidationsEmailJobsJobId200Response\Result;

final class GetValidationsEmailJobsJobId200Response extends DTO
{
    public Result $result;
}
