<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TemplateIdVersionIdPath7764c32c extends UriParams
{
    #[Required]
    public string $template_id;

    #[Required]
    public string $version_id;
}
