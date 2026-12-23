<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPatchIntegrationRequest extends DTO
{
    public bool $completed_integration;

    #[Required]
    public bool $enabled;

    #[Required]
    public string $entity_id;

    #[Required]
    public string $name;

    #[Required]
    public string $signin_url;

    #[Required]
    public string $signout_url;
}
