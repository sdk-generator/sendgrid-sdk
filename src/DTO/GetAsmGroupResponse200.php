<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetAsmGroupResponse200 extends DTO
{
    #[Length(max: 100)]
    public string $description;

    #[Required]
    public int $id;

    public bool $is_default;

    #[Length(max: 30)]
    public string $name;

    public int $unsubscribes;
}
