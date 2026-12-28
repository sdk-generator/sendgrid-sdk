<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post\Notifications;
use \SendGridSDK\Enums\McContactsFileType;

final class Post extends DTO
{
    public McContactsFileType $file_type;

    public Strings $list_ids;

    public int $max_file_size;

    public Notifications $notifications;

    public Strings $segment_ids;
}
