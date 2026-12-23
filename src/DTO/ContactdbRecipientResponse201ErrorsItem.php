<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Numbers;

final class ContactdbRecipientResponse201ErrorsItem extends DTO
{
    public Numbers $error_indices;

    public string $message;
}
