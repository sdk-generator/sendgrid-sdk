<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\Generations;

final class ListTemplateTemplatesQuery extends QueryParams
{
    public Generations $generations;

    #[Required, Range(min: 1, max: 200)]
    public float $page_size;

    public string $page_token;
}
