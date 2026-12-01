<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tags\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateTicketTagRequest extends JsonSerializableType
{
	use ReflectiveSerialization;

	#[JsonProperty('name')]
	public ?string $name;

	#[JsonProperty('archived')]
	public ?bool $archived;



    /**
     * @param array{
     *   name?: ?string,
     *   archived?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
		$this->name = $values['name'] ?? null;
		$this->archived = $values['archived'] ?? null;

		if (array_key_exists('name', $values)) {
			$this->_dirtyFields['name'] = true;
		}
		if (array_key_exists('archived', $values)) {
			$this->_dirtyFields['archived'] = true;
		}
    }


      public function toMultipart(): array
      {
          $parts = [];
          if ($this->name !== null) {
              $parts[] = [
                  'name' => 'name',
                  'contents' => $this->name,
              ];
          }

          if ($this->archived !== null) {
              $parts[] = [
                  'name' => 'archived',
                  'contents' => $this->archived ? 'true' : 'false',
              ];
          }

          return $parts;
      }
    
    public function validate(): void
    {
        Validator::validateString($this->name, 'name', minLength: 1, maxLength: 120);
    }


}
