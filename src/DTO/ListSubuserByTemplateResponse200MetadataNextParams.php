<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListSubuserByTemplateResponse200MetadataNextParams extends DTO
{
    public int $after_subuser_id;

    public int $limit;

    public string $username;
}
