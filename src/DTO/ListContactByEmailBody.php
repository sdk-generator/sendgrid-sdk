<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ListContactByEmailBody extends DTO
{
    #[Length(max: 254)]
    public string $anonymous_id;

    #[Required]
    public Strings $emails;

    #[Length(max: 254)]
    public string $external_id;

    public string $phone_number_id;
}
