<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SinglesendResponse;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class SendTo extends DTO
{
    public bool $all;

    #[Length(max: 50)]
    public Strings $list_ids;

    #[Length(max: 10)]
    public Strings $segment_ids;
}
