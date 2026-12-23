<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;
use \SendGridSDK\Enums\LmcContactdbFileType;

final class ExportRecipientBody extends DTO
{
    public LmcContactdbFileType $file_type;

    public Integers $list_ids;

    public int $max_file_size;

    public ExportRecipientBodyNotifications $notifications;

    public Integers $segment_ids;
}
