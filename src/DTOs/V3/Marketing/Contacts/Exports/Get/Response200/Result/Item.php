<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\Marketing\Contacts\Exports\Get\Response200\Result\Item\{Lists, Segments};
use \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get\Response200\Result\Item\Metadata;

final class Item extends DTO
{
    public Metadata $_metadata;

    public string $completed_at;

    public string $created_at;

    public string $expires_at;

    public string $export_type;

    public string $id;

    public Lists $lists;

    public Segments $segments;

    public string $status;

    public Strings $urls;

    public string $user_id;
}
