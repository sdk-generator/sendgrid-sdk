<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailValidationStatus;

final class GetValidationsEmailJobs200ResponseResultItem extends DTO
{
    public float $finished_at;

    public string $id;

    public float $started_at;

    public EmailValidationStatus $status;
}
