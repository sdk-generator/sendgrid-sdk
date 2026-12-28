<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Mail\Send\Post\TrackingSettings\{
    ClickTracking, Ganalytics, OpenTracking, SubscriptionTracking
};

final class TrackingSettings extends DTO
{
    public ClickTracking $click_tracking;

    public Ganalytics $ganalytics;

    public OpenTracking $open_tracking;

    public SubscriptionTracking $subscription_tracking;
}
