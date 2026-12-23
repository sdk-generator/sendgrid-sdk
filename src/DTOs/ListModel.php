<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ListModel extends DTO
{
    public SelfMetadata $_metadata;

    public int $contact_count;

    #[Length(min: 36, max: 36)]
    public string $id;

    public string $name;
}
