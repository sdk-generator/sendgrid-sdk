<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetMarketingListQuery extends QueryParams
{
    public bool $contact_sample;
}
