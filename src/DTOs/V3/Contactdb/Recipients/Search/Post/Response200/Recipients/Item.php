<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post\Response200\Recipients;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Contactdb\Recipients\Search\Post\Response200\Recipients\Item\CustomFields;

final class Item extends DTO
{
    public int $created_at;

    public CustomFields $custom_fields;

    public string $email;

    public string $first_name;

    public string $id;

    public int $last_clicked;

    public int $last_emailed;

    public int $last_opened;

    public int $updated_at;
}
