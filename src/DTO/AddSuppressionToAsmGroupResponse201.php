<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddSuppressionToAsmGroupResponse201 extends DTO
{
    public Strings $recipient_emails;
}
