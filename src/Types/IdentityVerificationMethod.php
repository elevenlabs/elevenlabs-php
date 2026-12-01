<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum IdentityVerificationMethod: string
{
  case Unverified = 'unverified';
  case WorkspaceAsserted = 'workspace_asserted';
  case ProviderAsserted = 'provider_asserted';
  case ChallengeVerified = 'challenge_verified';
}
