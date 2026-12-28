<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Post\Notifications;
use \SendGridSDK\Enums\LmcContactdbFileType;

final class Post extends DTO
{
    public LmcContactdbFileType $file_type;

    public Integers $list_ids;

    public int $max_file_size;

    public Notifications $notifications;

    public Integers $segment_ids;
}
