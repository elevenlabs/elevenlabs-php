<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class WorkflowSayNodeModelOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "say",
        "label": "test-value",
        "position": {
            "x": 1,
            "y": 1
        },
        "edge_order": [
            "test-value"
        ],
        "conversation_config": {
            "asr": {
                "keywords": [
                    "test-value"
                ]
            },
            "turn": {
                "turn_timeout": 1,
                "initial_wait_time": 1,
                "silence_end_call_timeout": 1,
                "speculative_turn": true,
                "retranscribe_on_turn_timeout": true,
                "interruption_ignore_terms": [
                    "test-value"
                ],
                "interruption_ignore_term_languages": [
                    "test-value"
                ],
                "merge_with_default_ignore_terms": true,
                "transcribe_on_disabled_interruptions": true,
                "noisy_environment_message": "test-value"
            },
            "tts": {
                "voice_id": "test-value",
                "expressive_mode": true,
                "stability": 1,
                "speed": 1,
                "similarity_boost": 1,
                "clone_strength": 1,
                "gain_db": 1,
                "enable_phoneme_tags": true
            },
            "conversation": {
                "text_only": true,
                "max_duration_seconds": 1,
                "monitoring_enabled": true,
                "source_attribution": true
            },
            "language_presets": {
                "key": {
                    "overrides": {
                        "asr": {
                            "keywords": [
                                "test-value"
                            ]
                        }
                    }
                }
            },
            "agent": {
                "first_message": "test-value",
                "language": "test-value",
                "hinglish_mode": true,
                "disable_first_message_interruptions": true,
                "max_conversation_duration_message": "test-value"
            }
        },
        "additional_prompt": "test-value",
        "additional_knowledge_base": [
            {
                "type": "file",
                "name": "test-value",
                "id": "test-value",
                "usage_mode": "prompt"
            }
        ],
        "additional_tool_ids": [
            "test-value"
        ],
        "message": {
            "type": "literal",
            "text": "test-value",
            "text_translations": {
                "key": {
                    "value": "test-value"
                }
            }
        },
        "wait_for_speech_completion": true,
        "wait_for_user_response": true
    }
    JSON;

    $instance = \ElevenLabs\Types\WorkflowSayNodeModelOutput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
