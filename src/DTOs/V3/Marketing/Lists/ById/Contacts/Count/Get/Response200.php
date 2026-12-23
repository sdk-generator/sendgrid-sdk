<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Lists\ById\Contacts\Count\Get;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $billable_count;

    public int $contact_count;
}
