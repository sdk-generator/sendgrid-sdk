<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Batch;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    #[Required, Length(max: 100)]
    public Strings $ids;
}
