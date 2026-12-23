<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class SinglesendResponseSendTo extends DTO
{
    public bool $all;

    #[Items(max: 50)]
    public Strings $list_ids;

    #[Items(max: 10)]
    public Strings $segment_ids;
}
