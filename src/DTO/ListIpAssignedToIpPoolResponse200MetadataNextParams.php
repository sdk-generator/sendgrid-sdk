<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListIpAssignedToIpPoolResponse200MetadataNextParams extends DTO
{
    public ?string $after_key;

    public string $include_region;

    public string $limit;
}
