<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result\Checks\{Additional, Domain, LocalPart};

final class Checks extends DTO
{
    #[Required]
    public Additional $additional;

    #[Required]
    public Domain $domain;

    #[Required]
    public LocalPart $local_part;
}
