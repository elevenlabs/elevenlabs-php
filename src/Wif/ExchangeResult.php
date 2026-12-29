<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal */
final class ExchangeResult
{
  /** @param float $sentAt The WIF clock when the successful request was sent; expires_in counts from then. */
  public function __construct(
    public readonly string $accessToken,
    public readonly float $expiresIn,
    public readonly string $scope,
    public readonly float $sentAt
  ) {
  }
}
