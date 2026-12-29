<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Reads the source token from a file on every exchange. */
final class FileSource extends BuiltInSource
{
  public function __construct(
    public readonly string $path,
    public readonly string $format,
    public readonly ?string $jsonField
  ) {
    if ($path === '') {
      throw WorkloadIdentityException::configInvalid('token_source.path is required');
    }
    if ($format !== 'text' && $format !== 'json') {
      throw WorkloadIdentityException::configInvalid('token_source.format must be text or json');
    }
    if ($format === 'json' && ($jsonField === null || $jsonField === '')) {
      throw WorkloadIdentityException::configInvalid('token_source.json_field is required');
    }
  }

  public function describe(): string
  {
    return 'file source ' . $this->path;
  }

  protected function fetch(): string
  {
    if (!file_exists($this->path)) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ': no such file or directory');
    }
    if (!is_file($this->path)) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ' is not a regular file');
    }
    $data = Files::readAtMost($this->path, SourceHttp::MAX_SOURCE_TOKEN_BYTES + 1);
    if ($data === null) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ': ' . Files::reason($this->path));
    }
    if (strlen($data) > SourceHttp::MAX_SOURCE_TOKEN_BYTES) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ' is over 16 KB');
    }
    if ($this->format === 'json') {
      $value = SourceHttp::jsonString($data, (string) $this->jsonField);
      if ($value === null) {
        throw WorkloadIdentityException::sourceUnavailable(
          $this->describe() . ' has no string field ' . $this->jsonField
        );
      }
      return $value;
    }
    return $data;
  }
}
