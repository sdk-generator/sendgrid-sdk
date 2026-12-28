<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;

final class Asm extends DTO
{
    #[Required]
    public int $group_id;

    #[Length(max: 25)]
    public Integers $groups_to_display;
}
