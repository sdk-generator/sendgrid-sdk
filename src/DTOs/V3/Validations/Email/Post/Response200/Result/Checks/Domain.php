<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result\Checks;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Domain extends DTO
{
    #[Required]
    public bool $has_mx_or_a_record;

    #[Required]
    public bool $has_valid_address_syntax;

    #[Required]
    public bool $is_suspected_disposable_address;
}
