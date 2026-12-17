<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum OAuth2PasswordGrantResponseAuthType: string
{
  case Oauth2PasswordGrant = 'oauth2_password_grant';
}
