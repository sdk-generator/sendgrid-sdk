<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\PutValidationsEmailJobs200Response\UploadHeaders;

final class PutValidationsEmailJobs200Response extends DTO
{
    public string $job_id;

    public UploadHeaders $upload_headers;

    public string $upload_uri;
}
