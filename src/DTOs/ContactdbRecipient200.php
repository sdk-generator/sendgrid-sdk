<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactdbRecipient200Recipients;

final class ContactdbRecipient200 extends DTO
{
    public ContactdbRecipient200Recipients $recipients;
}
