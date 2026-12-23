<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ListBatchedContactBody extends DTO
{
    #[Required, Items(max: 100)]
    public Strings $ids;
}
