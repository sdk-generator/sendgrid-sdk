<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{
    ListExportContactResponse200ResultItemLists, ListExportContactResponse200ResultItemSegments, Strings
};

final class ListExportContactResponse200ResultItem extends DTO
{
    public ListExportContactResponse200ResultItemMetadata $_metadata;

    public string $completed_at;

    public string $created_at;

    public string $expires_at;

    public string $export_type;

    public string $id;

    public ListExportContactResponse200ResultItemLists $lists;

    public ListExportContactResponse200ResultItemSegments $segments;

    public string $status;

    public Strings $urls;

    public string $user_id;
}
