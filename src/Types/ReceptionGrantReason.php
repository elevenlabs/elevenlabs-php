<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Why a period ended. Stripe values map from ``invoice.billing_reason``.
 */
enum ReceptionGrantReason: string
{
  case NewSubscription = 'new_subscription';
  case Renewal = 'renewal';
  case TierChange = 'tier_change';
  case AnnualRefresh = 'annual_refresh';
  case Trial = 'trial';
  case Admin = 'admin';
  case SubscriptionEnded = 'subscription_ended';
}
