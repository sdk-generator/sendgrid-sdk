<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\GetValidationsEmailJobsJobId200Response;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetValidationsEmailJobsJobId200Response\Result\Errors;
use \SendGridSDK\Enums\EmailValidationStatus1;

final class Result extends DTO
{
    public Errors $errors;

    public float $finished_at;

    public string $id;

    public bool $is_download_available;

    public float $segments;

    public float $segments_processed;

    public float $started_at;

    public EmailValidationStatus1 $status;
}
