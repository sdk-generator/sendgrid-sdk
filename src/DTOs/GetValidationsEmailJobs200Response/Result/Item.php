<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\GetValidationsEmailJobs200Response\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailValidationStatus;

final class Item extends DTO
{
    public float $finished_at;

    public string $id;

    public float $started_at;

    public EmailValidationStatus $status;
}
