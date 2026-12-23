<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\McContactsFileType;

final class ExportContactBody extends DTO
{
    public McContactsFileType $file_type;

    public Strings $list_ids;

    public int $max_file_size;

    public ExportContactBodyNotifications $notifications;

    public Strings $segment_ids;
}
