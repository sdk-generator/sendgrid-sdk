<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateEmailResponse200ResultChecksDomain extends DTO
{
    #[Required]
    public bool $has_mx_or_a_record;

    #[Required]
    public bool $has_valid_address_syntax;

    #[Required]
    public bool $is_suspected_disposable_address;
}
