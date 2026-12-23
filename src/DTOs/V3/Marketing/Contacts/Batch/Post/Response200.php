<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Batch\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBatchedContactResponse200Result;

final class Response200 extends DTO
{
    public ListBatchedContactResponse200Result $result;
}
