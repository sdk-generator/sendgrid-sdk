<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class DeleteSuppressionBouncesBody extends DTO
{
    public bool $delete_all;

    public Strings $emails;
}
