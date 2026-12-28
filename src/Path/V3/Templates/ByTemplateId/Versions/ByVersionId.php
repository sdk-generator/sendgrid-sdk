<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Templates\ByTemplateId\Versions;

use \SDKRuntime\Request\UriParams;

final class ByVersionId extends UriParams
{
    public string $template_id;

    public string $version_id;
}
