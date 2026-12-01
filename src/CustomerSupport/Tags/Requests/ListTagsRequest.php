<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tags\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListTagsRequest extends JsonSerializableType
{
    /**
     * @var ?array $ids Only return ticket tags with these IDs.
     */
    public ?array $ids;

    /**
     * @var ?bool $includeArchived Whether to include archived ticket tags.
     */
    public ?bool $includeArchived;

    /**
     * @var ?int $pageSize Number of ticket tags to return.
     */
    public ?int $pageSize;

    /**
     * @var ?string $cursor Used for fetching next page. Cursor is returned in the response.
     */
    public ?string $cursor;

    /**
     * @param array{
     *   ids?: ?array,
     *   includeArchived?: ?bool,
     *   pageSize?: ?int,
     *   cursor?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->ids = $values['ids'] ?? null;
        $this->includeArchived = $values['includeArchived'] ?? null;
        $this->pageSize = $values['pageSize'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
    }

    /**
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self([
            'ids' => $data['ids'] ?? null,
            'includeArchived' => $data['include_archived'] ?? null,
            'pageSize' => $data['page_size'] ?? null,
            'cursor' => $data['cursor'] ?? null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->ids !== null) {
            $result['ids'] = $this->ids;
        }
        if ($this->includeArchived !== null) {
            $result['include_archived'] = $this->includeArchived;
        }
        if ($this->pageSize !== null) {
            $result['page_size'] = $this->pageSize;
        }
        if ($this->cursor !== null) {
            $result['cursor'] = $this->cursor;
        }
        return $result;
    }
}
