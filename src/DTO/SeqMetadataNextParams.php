<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SeqMetadataNextParams extends DTO
{
    public string $after_key;
}
