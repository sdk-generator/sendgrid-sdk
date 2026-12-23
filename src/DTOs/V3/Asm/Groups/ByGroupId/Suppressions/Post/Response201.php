<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Asm\Groups\ByGroupId\Suppressions\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response201 extends DTO
{
    public Strings $recipient_emails;
}
