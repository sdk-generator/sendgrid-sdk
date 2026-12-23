<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse200SubuserAccess;

final class ListSubuserByTemplateResponse200 extends DTO
{
    public ListSubuserByTemplateResponse200Metadata $_metadata;

    public bool $has_restricted_subuser_access;

    public ListSubuserByTemplateResponse200SubuserAccess $subuser_access;
}
