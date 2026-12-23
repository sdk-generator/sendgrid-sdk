<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\PutValidationsEmailJobs200ResponseUploadHeaders;

final class PutValidationsEmailJobs200Response extends DTO
{
    public string $job_id;

    public PutValidationsEmailJobs200ResponseUploadHeaders $upload_headers;

    public string $upload_uri;
}
