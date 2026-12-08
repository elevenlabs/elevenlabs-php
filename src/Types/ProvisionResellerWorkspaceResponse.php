<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ProvisionResellerWorkspaceResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  #[JsonProperty('business_name', required: true)]
  public string $businessName;

  #[JsonProperty('billing_tier', required: true)]
  public ?string $billingTier;

  #[JsonProperty('receptionist_count', required: true)]
  public int $receptionistCount;

  #[JsonProperty('calls_last_30_days', required: true)]
  public int $callsLast30Days;

  #[JsonProperty('created_at_unix', required: true)]
  public int $createdAtUnix;

  /**
   * The reseller-managed subscription, when this workspace has one. None means the reseller sells nothing here: no tier is assigned yet, or the workspace pays for its own subscription (see charge_customer).
   */
  #[JsonProperty('subscription')]
  public ?\ElevenLabs\Types\ResellerWorkspaceSubscription $subscription;

  /**
   * The workspace pays for its own subscription, so its tier can't be assigned or changed here.
   */
  #[JsonProperty('charge_customer')]
  public ?bool $chargeCustomer;

  /**
   * Whether this workspace can be soft-deleted. Standard billing requires it to have no paid plan or ongoing Stripe subscription.
   */
  #[JsonProperty('can_delete')]
  public ?bool $canDelete;

  /**
   * A charge for this workspace is unpaid. Assigning or changing a tier is refused until it clears, so surface it rather than letting it fail.
   */
  #[JsonProperty('has_payment_issue')]
  public ?bool $hasPaymentIssue;

  /**
   * The customer's main contact: the email of the workspace's earliest admin that is a person. None until someone invited as admin joins.
   */
  #[JsonProperty('owner_email')]
  public ?string $ownerEmail;

  /**
   * When onboarding finished. Until then the onboarding wizard may replace or remove the workspace's business data.
   */
  #[JsonProperty('onboarding_completed_at_unix')]
  public ?int $onboardingCompletedAtUnix;

  /**
   * @var array<string, string>|null
   * Your own key-value pairs for the workspace.
   */
  #[JsonProperty('metadata'), ArrayType(['string' => 'string'])]
  public ?array $metadata;

  /**
   * @var \ElevenLabs\Types\TeamInviteResult[]|null
   */
  #[JsonProperty('member_results'), ArrayType([\ElevenLabs\Types\TeamInviteResult::class])]
  public ?array $memberResults;

  /**
   * @param array{
   *   workspaceId: string,
   *   businessName: string,
   *   billingTier: ?string,
   *   receptionistCount: int,
   *   callsLast30Days: int,
   *   createdAtUnix: int,
   *   subscription?: ?\ElevenLabs\Types\ResellerWorkspaceSubscription,
   *   chargeCustomer?: ?bool,
   *   canDelete?: ?bool,
   *   hasPaymentIssue?: ?bool,
   *   ownerEmail?: ?string,
   *   onboardingCompletedAtUnix?: ?int,
   *   metadata?: array<string, string>|null,
   *   memberResults?: \ElevenLabs\Types\TeamInviteResult[]|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->workspaceId = $values['workspaceId'];
    $this->businessName = $values['businessName'];
    $this->billingTier = $values['billingTier'];
    $this->receptionistCount = $values['receptionistCount'];
    $this->callsLast30Days = $values['callsLast30Days'];
    $this->createdAtUnix = $values['createdAtUnix'];
    $this->subscription = $values['subscription'] ?? null;
    $this->chargeCustomer = $values['chargeCustomer'] ?? null;
    $this->canDelete = $values['canDelete'] ?? null;
    $this->hasPaymentIssue = $values['hasPaymentIssue'] ?? null;
    $this->ownerEmail = $values['ownerEmail'] ?? null;
    $this->onboardingCompletedAtUnix = $values['onboardingCompletedAtUnix'] ?? null;
    $this->metadata = $values['metadata'] ?? null;
    $this->memberResults = $values['memberResults'] ?? null;

    $this->_dirtyFields = [
      'workspace_id' => true,
      'business_name' => true,
      'billing_tier' => true,
      'receptionist_count' => true,
      'calls_last_30_days' => true,
      'created_at_unix' => true
    ];
    if (array_key_exists('subscription', $values)) {
      $this->_dirtyFields['subscription'] = true;
    }
    if (array_key_exists('chargeCustomer', $values)) {
      $this->_dirtyFields['charge_customer'] = true;
    }
    if (array_key_exists('canDelete', $values)) {
      $this->_dirtyFields['can_delete'] = true;
    }
    if (array_key_exists('hasPaymentIssue', $values)) {
      $this->_dirtyFields['has_payment_issue'] = true;
    }
    if (array_key_exists('ownerEmail', $values)) {
      $this->_dirtyFields['owner_email'] = true;
    }
    if (array_key_exists('onboardingCompletedAtUnix', $values)) {
      $this->_dirtyFields['onboarding_completed_at_unix'] = true;
    }
    if (array_key_exists('metadata', $values)) {
      $this->_dirtyFields['metadata'] = true;
    }
    if (array_key_exists('memberResults', $values)) {
      $this->_dirtyFields['member_results'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'business_name',
      'contents' => $this->businessName
    ];

    $parts[] = [
      'name' => 'billing_tier',
      'contents' => $this->billingTier
    ];

    $parts[] = [
      'name' => 'receptionist_count',
      'contents' => (string) $this->receptionistCount
    ];

    $parts[] = [
      'name' => 'calls_last_30_days',
      'contents' => (string) $this->callsLast30Days
    ];

    $parts[] = [
      'name' => 'created_at_unix',
      'contents' => (string) $this->createdAtUnix
    ];

    if ($this->subscription !== null) {
      $parts[] = [
        'name' => 'subscription',
        'contents' => json_encode($this->subscription),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->chargeCustomer !== null) {
      $parts[] = [
        'name' => 'charge_customer',
        'contents' => $this->chargeCustomer ? 'true' : 'false'
      ];
    }

    if ($this->canDelete !== null) {
      $parts[] = [
        'name' => 'can_delete',
        'contents' => $this->canDelete ? 'true' : 'false'
      ];
    }

    if ($this->hasPaymentIssue !== null) {
      $parts[] = [
        'name' => 'has_payment_issue',
        'contents' => $this->hasPaymentIssue ? 'true' : 'false'
      ];
    }

    if ($this->ownerEmail !== null) {
      $parts[] = [
        'name' => 'owner_email',
        'contents' => $this->ownerEmail
      ];
    }

    if ($this->onboardingCompletedAtUnix !== null) {
      $parts[] = [
        'name' => 'onboarding_completed_at_unix',
        'contents' => (string) $this->onboardingCompletedAtUnix
      ];
    }

    if ($this->metadata !== null) {
      $parts[] = [
        'name' => 'metadata',
        'contents' => json_encode($this->metadata),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->memberResults !== null) {
      $parts[] = [
        'name' => 'member_results',
        'contents' => json_encode($this->memberResults),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->subscription?->validate();
    foreach ($this->memberResults ?? [] as $item) {
      $item->validate();
    }
  }
}
