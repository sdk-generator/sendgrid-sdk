<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SsoCertificateBody extends DTO
{
    public float $id;

    public string $intergration_id;

    public float $not_after;

    public float $not_before;

    public string $public_certificate;
}
