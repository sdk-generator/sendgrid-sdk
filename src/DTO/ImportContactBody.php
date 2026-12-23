<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{NullableStrings, Strings};

#[Schema('{"properties":{"field_mappings":{"uniqueItems":false}}}')]
final class ImportContactBody extends DTO
{
    #[Required, Items(min: 1)]
    public NullableStrings $field_mappings;

    #[Wire('file_type')]
    public const string FILE_TYPE = 'csv';

    public Strings $list_ids;
}
