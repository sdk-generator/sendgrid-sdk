<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\EmailLogsGetMessageByIdResponse;

use \SDKRuntime\Attributes\Discriminator;
use \SendGridSDK\DTOs\{
    BounceEvent, ClickEvent, DeferredEvent, DeliveredEvent, DroppedEvent, GroupResubscribeEvent, GroupUnsubscribeEvent,
    OpenEvent, ProcessedEvent, ReceivedEvent, SpamReportEvent, UnsubscribeEvent
};
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    #[Discriminator('event', ['bounce' => BounceEvent::class, 'cancel_drop' => DroppedEvent::class, 'click' => ClickEvent::class, 'deferred' => DeferredEvent::class, 'delivered' => DeliveredEvent::class, 'dropped' => DroppedEvent::class, 'group_resubscribe' => GroupResubscribeEvent::class, 'group_unsubscribe' => GroupUnsubscribeEvent::class, 'open' => OpenEvent::class, 'processed' => ProcessedEvent::class, 'received' => ReceivedEvent::class, 'spamreport' => SpamReportEvent::class, 'unsubscribe' => UnsubscribeEvent::class])]
    protected BounceEvent|ClickEvent|DeferredEvent|DeliveredEvent|DroppedEvent|OpenEvent|ProcessedEvent|ReceivedEvent|SpamReportEvent|GroupUnsubscribeEvent|GroupResubscribeEvent|UnsubscribeEvent $type;
}
