<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse401Errors;

final class ListSubuserByTemplateResponse401 extends DTO
{
    public ListSubuserByTemplateResponse401Errors $errors;
}
