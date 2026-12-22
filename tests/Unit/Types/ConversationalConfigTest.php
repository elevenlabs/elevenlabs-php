<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ConversationalConfigTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "asr": {
            "quality": "high",
            "provider": "elevenlabs",
            "user_input_audio_format": "pcm_8000",
            "keywords": [
                "test-value"
            ]
        },
        "turn": {
            "turn_timeout": 1,
            "initial_wait_time": 1,
            "silence_end_call_timeout": 1,
            "turn_eagerness": "patient",
            "spelling_patience": "auto",
            "speculative_turn": true,
            "retranscribe_on_turn_timeout": true,
            "turn_model": "turn_v2",
            "interruption_ignore_terms": [
                "test-value"
            ],
            "interruption_ignore_term_languages": [
                "test-value"
            ],
            "merge_with_default_ignore_terms": true,
            "transcribe_on_disabled_interruptions": true,
            "soft_timeout_config": {
                "timeout_seconds": 1,
                "message": "test-value",
                "additional_soft_timeout_messages": [
                    "test-value"
                ],
                "use_llm_generated_message": true,
                "randomize_fillers": true,
                "max_soft_timeouts_per_generation": 1,
                "pause_after_filler": true,
                "llm_generated_message_prompt_override": "test-value",
                "disable_until_first_user_message": true
            },
            "noisy_environment_detection": true,
            "noisy_environment_message": "test-value"
        },
        "tts": {
            "model_id": "eleven_turbo_v2",
            "voice_id": "test-value",
            "supported_voices": [
                {
                    "label": "test-value",
                    "voice_id": "test-value",
                    "description": "test-value",
                    "language": "test-value",
                    "model_family": "turbo",
                    "optimize_streaming_latency": 0,
                    "stability": 0,
                    "speed": 0.7,
                    "similarity_boost": 0,
                    "clone_strength": 0,
                    "gain_db": -12
                }
            ],
            "expressive_mode": true,
            "suggested_audio_tags": [
                {
                    "tag": "test-value",
                    "description": "test-value"
                }
            ],
            "agent_output_audio_format": "pcm_8000",
            "optimize_streaming_latency": 0,
            "stability": 0,
            "speed": 0.7,
            "similarity_boost": 0,
            "clone_strength": 0,
            "gain_db": -12,
            "text_normalisation_type": "system_prompt",
            "pronunciation_dictionary_locators": [
                {
                    "pronunciation_dictionary_id": "test-value",
                    "version_id": "test-value"
                }
            ],
            "enable_phoneme_tags": true,
            "audio_effects": {
                "filter_preset_id": "test-value",
                "distance": 0,
                "environment_id": "test-value",
                "background_noise_id": "test-value",
                "send_level": 0,
                "pan": -1
            }
        },
        "conversation": {
            "text_only": true,
            "max_duration_seconds": 1,
            "max_duration_warning_seconds": 1,
            "client_events": [
                "conversation_initiation_metadata"
            ],
            "file_input": {
                "enabled": true,
                "max_files_in_memory": 1,
                "max_files_per_conversation": 1
            },
            "monitoring_enabled": true,
            "monitoring_events": [
                "conversation_initiation_metadata"
            ],
            "dtmf_input_settings": {
                "dtmf_input_timeout": 0.5,
                "hash_terminator": true,
                "redact_input": true
            },
            "background_sound": {
                "source_type": "preset",
                "source_id": "office2",
                "volume": 0.01,
                "crossfade_loop": true
            },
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
                },
                "first_message_translation": {
                    "source_hash": "test-value",
                    "text": "test-value"
                },
                "soft_timeout_translation": {
                    "source_hash": "test-value",
                    "text": "test-value"
                },
                "noisy_environment_message_translation": {
                    "source_hash": "test-value",
                    "text": "test-value"
                }
            }
        },
        "agent": {
            "first_message": "test-value",
            "language": "test-value",
            "hinglish_mode": true,
            "dynamic_variables": "test-value",
            "disable_first_message_interruptions": true,
            "max_conversation_duration_message": "test-value",
            "text_behavior_overrides": {
                "key": {
                    "verbosity": "auto",
                    "output_format": "mp3_22050_32",
                    "interaction_budget": "realtime"
                }
            },
            "subagent_config": {
                "pre_tool_speech": "force"
            },
            "prompt": {
                "prompt": "test-value",
                "llm": "gpt-4o-mini",
                "reasoning_effort": "none",
                "service_tier": "standard",
                "thinking_budget": 1,
                "enable_reasoning_summary": true,
                "temperature": 1,
                "max_tokens": 1,
                "tool_ids": [
                    "test-value"
                ],
                "tool_ids_strict": true,
                "enable_parallel_tool_calls": true,
                "mcp_server_ids": [
                    "test-value"
                ],
                "native_mcp_server_ids": [
                    "test-value"
                ],
                "ignore_default_personality": true,
                "timezone": "test-value",
                "cascade_timeout_seconds": 2
            }
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ConversationalConfig::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
