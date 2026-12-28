<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Emails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    #[Length(max: 254)]
    public string $anonymous_id;

    #[Required]
    public Strings $emails;

    #[Length(max: 254)]
    public string $external_id;

    public string $phone_number_id;
}
