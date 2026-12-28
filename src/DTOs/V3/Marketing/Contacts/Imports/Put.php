<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{NullableStrings, Strings};

final class Put extends DTO
{
    #[Required, Length(min: 1)]
    public NullableStrings $field_mappings;

    #[Wire('file_type')]
    public const string FILE_TYPE = 'csv';

    public Strings $list_ids;
}
