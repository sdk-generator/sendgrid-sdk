<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactResponse200Result;

final class ListContactResponse200 extends DTO
{
    public SelfMetadata $_metadata;

    public int $contact_count;

    public ListContactResponse200Result $result;
}
