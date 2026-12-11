<?php

declare(strict_types=1);

namespace SendGridSDK\PathParams\V3\Templates\ByTemplateId\Versions\ByVersionId;

final class Activate extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'template_id',
        'version_id',
    ];

    public string $template_id;
    public string $version_id;

    public function __construct(string $template_id, string $version_id)
    {
        $this->template_id = $template_id;
        $this->version_id = $version_id;
        $this->validateLevel('request');
    }
}
