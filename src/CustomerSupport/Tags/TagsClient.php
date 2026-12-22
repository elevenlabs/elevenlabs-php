<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tags;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;
use ElevenLabs\Utils\Validator;


use ElevenLabs\Exceptions\HttpValidationErrorException;


/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class TagsClient extends BaseService
{
    
    /** @var array|null Method-level configuration for list */
    protected ?array $listConfig = null;
    
    /** @var array|null Method-level configuration for create */
    protected ?array $createConfig = null;
    
    /** @var array|null Method-level configuration for update */
    protected ?array $updateConfig = null;
    

    
    /**
     * Set method-level configuration for list.
     *
     * @param array $config Configuration overrides for this method
     * @return $this
     */
    public function setListConfig(array $config): static
    {
        $this->listConfig = $config;
        return $this;
    }

    
    /**
     * Set method-level configuration for create.
     *
     * @param array $config Configuration overrides for this method
     * @return $this
     */
    public function setCreateConfig(array $config): static
    {
        $this->createConfig = $config;
        return $this;
    }

    
    /**
     * Set method-level configuration for update.
     *
     * @param array $config Configuration overrides for this method
     * @return $this
     */
    public function setUpdateConfig(array $config): static
    {
        $this->updateConfig = $config;
        return $this;
    }

    
    
    /**
     * List active ticket tags for the workspace, newest first. Requires support read permission.
     *
     * @param \ElevenLabs\CustomerSupport\Tags\Requests\ListTagsRequest $request Request parameters
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?\ElevenLabs\Types\PaginatedResultTicketTagResponse
     * @throws \ElevenLabs\Exceptions\ElevenlabsException
     * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
     */
    public function list(\ElevenLabs\CustomerSupport\Tags\Requests\ListTagsRequest $request = new \ElevenLabs\CustomerSupport\Tags\Requests\ListTagsRequest(), ?array $options = null): ?\ElevenLabs\Types\PaginatedResultTicketTagResponse
    {
        
        $ids = $request->ids;
        $includeArchived = $request->includeArchived;
        $pageSize = $request->pageSize;
        $cursor = $request->cursor;

        Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

        
        $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);
        
        $response = $this->sendRequest('get', "/v1/support/tags", array_merge(['query' => [
				'ids' => $ids,
				'include_archived' => $includeArchived,
				'page_size' => $pageSize,
				'cursor' => $cursor
			]], ['http_errors' => false]), $resolvedConfig);
        
        
        $body = $response->getBody()->getContents();
        
        
        
        $this->handleErrorResponse($response, $body, [
            
            422 => ['modelClass' => \ElevenLabs\Types\HttpValidationError::class, 'exceptionClass' => HttpValidationErrorException::class],
            
        ]);
        
        
        
        
        try {
        
        $result = Serializer::deserialize($body, \ElevenLabs\Types\PaginatedResultTicketTagResponse::class);
        
        } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
            throw new \ElevenLabs\Exceptions\ElevenlabsException(
                message: "Failed to deserialize the response: {$e->getMessage()}",
                previous: $e,
            );
        }
        return $result;
        
        
        
    }
    
    /**
     * Create a ticket tag for the workspace. Requires support write permission.
     *
     * @param \ElevenLabs\CustomerSupport\Tags\Requests\CreateTicketTagRequest $request Request body
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?\ElevenLabs\Types\TicketTagResponse
     * @throws \ElevenLabs\Exceptions\ElevenlabsException
     * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
     */
    public function create(\ElevenLabs\CustomerSupport\Tags\Requests\CreateTicketTagRequest $request, ?array $options = null): ?\ElevenLabs\Types\TicketTagResponse
    {
        
        $request->validate();

        
        $resolvedConfig = $this->getResolvedConfig($this->createConfig, $options);
        
        $response = $this->sendRequest('post', "/v1/support/tags", array_merge(['json' => $request], ['http_errors' => false]), $resolvedConfig);
        
        
        $body = $response->getBody()->getContents();
        
        
        
        $this->handleErrorResponse($response, $body, [
            
            422 => ['modelClass' => \ElevenLabs\Types\HttpValidationError::class, 'exceptionClass' => HttpValidationErrorException::class],
            
        ]);
        
        
        
        
        try {
        
        $result = Serializer::deserialize($body, \ElevenLabs\Types\TicketTagResponse::class);
        
        } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
            throw new \ElevenLabs\Exceptions\ElevenlabsException(
                message: "Failed to deserialize the response: {$e->getMessage()}",
                previous: $e,
            );
        }
        return $result;
        
        
        
    }
    
    /**
     * Update a ticket tag. Requires support write permission.
     *
     * @param string $tagId
     * @param \ElevenLabs\CustomerSupport\Tags\Requests\UpdateTicketTagRequest $request Request body
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?\ElevenLabs\Types\TicketTagResponse
     * @throws \ElevenLabs\Exceptions\ElevenlabsException
     * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
     */
    public function update(string $tagId, \ElevenLabs\CustomerSupport\Tags\Requests\UpdateTicketTagRequest $request = new \ElevenLabs\CustomerSupport\Tags\Requests\UpdateTicketTagRequest(), ?array $options = null): ?\ElevenLabs\Types\TicketTagResponse
    {
        
        $request->validate();

        
        $resolvedConfig = $this->getResolvedConfig($this->updateConfig, $options);
        
        $response = $this->sendRequest('patch', "/v1/support/tags/" . \ElevenLabs\Core\Client\RawClient::encodePathParam($tagId), array_merge(['json' => $request], ['http_errors' => false]), $resolvedConfig);
        
        
        $body = $response->getBody()->getContents();
        
        
        
        $this->handleErrorResponse($response, $body, [
            
            422 => ['modelClass' => \ElevenLabs\Types\HttpValidationError::class, 'exceptionClass' => HttpValidationErrorException::class],
            
        ]);
        
        
        
        
        try {
        
        $result = Serializer::deserialize($body, \ElevenLabs\Types\TicketTagResponse::class);
        
        } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
            throw new \ElevenLabs\Exceptions\ElevenlabsException(
                message: "Failed to deserialize the response: {$e->getMessage()}",
                previous: $e,
            );
        }
        return $result;
        
        
        
    }
    
}
