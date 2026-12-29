<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use ElevenLabs\Exceptions\ElevenlabsException;

/**
 * A workload identity federation failure; branch on category(), never on the message. Thrown as it is, both by
 * the client constructor (bad config) and by a request.
 */
class WorkloadIdentityException extends ElevenlabsException
{
  /** @internal */
  public function __construct(
    private readonly WorkloadIdentityErrorCategory $category,
    string $message,
    private readonly ?string $oauthError = null,
    private readonly ?string $oauthErrorDescription = null,
    private readonly bool $permanent = false
  ) {
    parent::__construct($message);
  }

  public function category(): WorkloadIdentityErrorCategory
  {
    return $this->category;
  }

  /** The exchange's OAuth error, on exchange_rejected only. */
  public function oauthError(): ?string
  {
    return $this->oauthError;
  }

  /** The exchange's OAuth error_description, on exchange_rejected only. */
  public function oauthErrorDescription(): ?string
  {
    return $this->oauthErrorDescription;
  }

  /** The WIF failure in $throwable's previous-exception chain, if there is one. */
  public static function find(\Throwable $throwable): ?self
  {
    for ($t = $throwable; $t !== null; $t = $t->getPrevious()) {
      if ($t instanceof self) {
        return $t;
      }
    }
    return null;
  }

  /** @internal Whether retrying the attempt that threw it is pointless. */
  public function isPermanent(): bool
  {
    return $this->category === WorkloadIdentityErrorCategory::ConfigInvalid || $this->permanent;
  }

  private static function of(WorkloadIdentityErrorCategory $category, string $cause, bool $permanent): self
  {
    return new self($category, 'ElevenLabs WIF ' . $category->value . ': ' . $cause, null, null, $permanent);
  }

  /** @internal */
  public static function configInvalid(string $cause): self
  {
    return self::of(WorkloadIdentityErrorCategory::ConfigInvalid, $cause, true);
  }

  /** @internal */
  public static function sourceUnavailable(string $cause): self
  {
    return self::of(WorkloadIdentityErrorCategory::SourceTokenUnavailable, $cause, false);
  }

  /** @internal A source_token_unavailable no retry can fix, such as an unset variable or a refused URL. */
  public static function sourceMisconfigured(string $cause): self
  {
    return self::of(WorkloadIdentityErrorCategory::SourceTokenUnavailable, $cause, true);
  }

  /** @internal */
  public static function exchangeUnavailable(string $cause): self
  {
    return self::of(WorkloadIdentityErrorCategory::ExchangeUnavailable, $cause, false);
  }

  /** @internal */
  public static function tokenRejected(string $cause): self
  {
    return self::of(WorkloadIdentityErrorCategory::TokenRejected, $cause, false);
  }
}
