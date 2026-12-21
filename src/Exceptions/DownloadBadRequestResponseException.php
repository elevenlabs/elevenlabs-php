<?php

declare(strict_types=1);

namespace ElevenLabs\Exceptions;

use ElevenLabs\History\Types\DownloadBadRequestResponse;

/**
 * Exception thrown when the API returns a 400 error with a DownloadBadRequestResponse response body.
 *
 * Provides typed access to the deserialized error model via getError().
 * Extends ElevenlabsApiException so callers can catch broadly (ElevenlabsApiException) or narrowly (DownloadBadRequestResponseException).
 */
class DownloadBadRequestResponseException extends ElevenlabsApiException
{
  /**
   * Create a new DownloadBadRequestResponseException instance.
   *
   * @param DownloadBadRequestResponse $error The deserialized error model
   * @param string $message The error message
   * @param int $statusCode The HTTP status code
   * @param mixed $body The response body
   * @param \Throwable|null $previous The previous exception for chaining
   */
  public function __construct(
    private readonly DownloadBadRequestResponse $error,
    string $message,
    int $statusCode,
    mixed $body,
    ?\Throwable $previous = null
  ) {
    parent::__construct(
      message: $message,
      statusCode: $statusCode,
      body: $body,
      previous: $previous
    );
  }

  /**
   * Get the typed error model from the API response.
   *
   * @return DownloadBadRequestResponse The deserialized error model
   */
  public function getError(): DownloadBadRequestResponse
  {
    return $this->error;
  }
}
