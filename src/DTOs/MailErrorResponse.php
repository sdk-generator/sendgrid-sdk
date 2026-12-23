<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\MailErrorResponseErrors;

final class MailErrorResponse extends DTO
{
    public MailErrorResponseErrors $errors;

    public string $id;
}
