<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum LlmChargeType: string
{
  case LlmInputTokens = 'llm_input_tokens';
  case LlmOutputTokens = 'llm_output_tokens';
  case LlmInputCacheReadTokens = 'llm_input_cache_read_tokens';
  case LlmInputCacheWriteTokens = 'llm_input_cache_write_tokens';
}
