<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** The built-in token sources; one created without an audience uses the credentials' pool. */
final class TokenSources
{
  /** Reads the token from a file on every exchange, such as a projected Kubernetes service account token. */
  public static function file(string $path): TokenSource
  {
    return new FileSource($path, 'text', null);
  }

  /** Reads the token from the string field $jsonField of a JSON file, on every exchange. */
  public static function jsonFile(string $path, string $jsonField): TokenSource
  {
    return new FileSource($path, 'json', $jsonField);
  }

  /** Reads the token from an environment variable on every exchange. */
  public static function env(string $name): TokenSource
  {
    return new EnvSource($name);
  }

  /** A GitHub Actions OIDC token; the job needs the id-token: write permission. */
  public static function githubActions(?string $audience = null): TokenSource
  {
    return new GitHubActionsSource($audience);
  }

  /** An ID token for the attached service account, from the GCE metadata server. */
  public static function gcp(?string $audience = null): TokenSource
  {
    return new GcpSource($audience);
  }

  /** A managed identity token from Azure VM IMDS (VMs and scale sets); $clientId selects a user-assigned identity. */
  public static function azure(?string $audience = null, ?string $clientId = null): TokenSource
  {
    return new AzureSource($audience, $clientId);
  }

  /**
   * A web identity token from STS GetWebIdentityToken, signed with the workload's AWS credentials (env keys, ECS
   * or EKS Pod Identity container credentials, or EC2 instance metadata).
   */
  public static function aws(?string $audience = null): TokenSource
  {
    return new AwsSource($audience);
  }

  /** Calls $callback for every exchange; it returns the source token. */
  public static function callback(callable $callback): TokenSource
  {
    return new CallbackSource(\Closure::fromCallable($callback));
  }
}
