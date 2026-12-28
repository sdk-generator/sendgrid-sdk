<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Templates\ByTemplateId\Versions\ByVersionId;

use \SDKRuntime\Request\UriParams;

final class Activate extends UriParams
{
    public string $template_id;

    public string $version_id;
}
