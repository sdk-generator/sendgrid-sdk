<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SsoIntegration extends DTO
{
    public string $audience_url;

    public bool $completed_integration;

    #[Required]
    public bool $enabled;

    #[Required]
    public string $entity_id;

    public string $id;

    #[Required]
    public float $last_updated;

    #[Required]
    public string $name;

    #[Required]
    public string $signin_url;

    #[Required]
    public string $signout_url;

    public string $single_signon_url;
}
