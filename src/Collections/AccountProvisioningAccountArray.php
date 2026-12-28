<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AccountProvisioningAccount;
use \TypedArray\TypedCollection;

final class AccountProvisioningAccountArray extends TypedCollection
{
    protected AccountProvisioningAccount $type;
}
