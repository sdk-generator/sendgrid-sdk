<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{
    ListExportRecipientResponse200ResultItemLists, ListExportRecipientResponse200ResultItemSegments, Strings
};
use \SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Result\Item\Metadata;

final class Item extends DTO
{
    public Metadata $_metadata;

    public string $completed_at;

    public string $created_at;

    public string $expires_at;

    public string $export_type;

    public string $id;

    public ListExportRecipientResponse200ResultItemLists $lists;

    public ListExportRecipientResponse200ResultItemSegments $segments;

    public string $status;

    public Strings $urls;

    public string $user_id;
}
