<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Campaigns\ByCampaignId\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Integers, Strings};

final class Response200 extends DTO
{
    public Strings $categories;

    public string $custom_unsubscribe_url;

    public string $html_content;

    public int $id;

    public string $ip_pool;

    public Integers $list_ids;

    public string $plain_content;

    public Integers $segment_ids;

    public int $sender_id;

    public string $status;

    public string $subject;

    public int $suppression_group_id;

    public string $title;
}
