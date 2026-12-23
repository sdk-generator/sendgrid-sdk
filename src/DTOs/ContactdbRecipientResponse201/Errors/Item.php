<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ContactdbRecipientResponse201\Errors;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Numbers;

final class Item extends DTO
{
    public Numbers $error_indices;

    public string $message;
}
