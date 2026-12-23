<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\InvalidEmails;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Delete extends DTO
{
    public bool $delete_all;

    public Strings $emails;
}
