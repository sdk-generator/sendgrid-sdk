<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateRecipientBodyItem extends DTO
{
    #[Required]
    public string $email;

    public string $first_name;

    public string $last_name;
}
