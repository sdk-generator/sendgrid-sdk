<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class RecipientsDataErasureEraseRecipientsRequest extends DTO
{
    #[Required, Length(min: 1, max: 5000)]
    public Strings $email_addresses;
}
