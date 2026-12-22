<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Agents;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class AgentsWireTest extends TestCase
{
  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $asrQuality = \ElevenLabs\Types\AsrQuality::High->value;

    $asrProvider = \ElevenLabs\Types\AsrProvider::Elevenlabs->value;

    $asrInputFormat = \ElevenLabs\Types\AsrInputFormat::Pcm8000->value;

    $asrConversationalConfig = new \ElevenLabs\Types\AsrConversationalConfig([
      'quality' => $asrQuality,
      'provider' => $asrProvider,
      'userInputAudioFormat' => $asrInputFormat,
      'keywords' => []
    ]);

    $turnEagerness = \ElevenLabs\Types\TurnEagerness::Patient->value;

    $spellingPatience = \ElevenLabs\Types\SpellingPatience::Auto->value;

    $turnModel = \ElevenLabs\Types\TurnModel::TurnV2->value;

    $softTimeoutConfig = new \ElevenLabs\Types\SoftTimeoutConfig([
      'timeoutSeconds' => -1,
      'message' => 'Hhmmmm...yeah.',
      'additionalSoftTimeoutMessages' => [],
      'useLlmGeneratedMessage' => true,
      'randomizeFillers' => true,
      'maxSoftTimeoutsPerGeneration' => 1,
      'pauseAfterFiller' => false,
      'llmGeneratedMessagePromptOverride' => 'llm_generated_message_prompt_override',
      'disableUntilFirstUserMessage' => true
    ]);

    $turnConfig = new \ElevenLabs\Types\TurnConfig([
      'turnTimeout' => 7,
      'initialWaitTime' => 0.06,
      'silenceEndCallTimeout' => -1,
      'turnEagerness' => $turnEagerness,
      'spellingPatience' => $spellingPatience,
      'speculativeTurn' => false,
      'retranscribeOnTurnTimeout' => false,
      'turnModel' => $turnModel,
      'interruptionIgnoreTerms' => [],
      'interruptionIgnoreTermLanguages' => [],
      'mergeWithDefaultIgnoreTerms' => false,
      'transcribeOnDisabledInterruptions' => false,
      'softTimeoutConfig' => $softTimeoutConfig,
      'noisyEnvironmentDetection' => true,
      'noisyEnvironmentMessage' =>
        'Sorry, I am hearing other people around you. Could you move to a quiet place?'
    ]);

    $ttsConversationalModel = \ElevenLabs\Types\TtsConversationalModel::ElevenTurboV2->value;

    $ttsModelFamily = \ElevenLabs\Types\TtsModelFamily::Turbo->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $supportedVoice = new \ElevenLabs\Types\SupportedVoice([
      'label' => 'label',
      'voiceId' => 'voice_id',
      'description' => 'description',
      'language' => 'language',
      'modelFamily' => $ttsModelFamily,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1.1,
      'similarityBoost' => 0.58,
      'cloneStrength' => 0.67,
      'gainDb' => -10.37
    ]);

    $suggestedAudioTag = new \ElevenLabs\Types\SuggestedAudioTag([
      'tag' => 'tag',
      'description' => 'description'
    ]);

    $ttsOutputFormat = \ElevenLabs\Types\TtsOutputFormat::Pcm8000->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $textNormalisationType = \ElevenLabs\Types\TextNormalisationType::SystemPrompt->value;

    $pydanticPronunciationDictionaryVersionLocator = new \ElevenLabs\Types\PydanticPronunciationDictionaryVersionLocator(
      [
        'pronunciationDictionaryId' => 'pronunciation_dictionary_id',
        'versionId' => 'version_id'
      ]
    );

    $effectsSpecOutput = new \ElevenLabs\Types\EffectsSpecOutput([
      'filterPresetId' => 'filter_preset_id',
      'distance' => 0.73,
      'environmentId' => 'environment_id',
      'backgroundNoiseId' => 'background_noise_id',
      'sendLevel' => 1,
      'pan' => 0.93
    ]);

    $ttsConversationalConfigOutput = new \ElevenLabs\Types\TtsConversationalConfigOutput([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'cjVigY5qzO86Huf0OWal',
      'supportedVoices' => [],
      'expressiveMode' => true,
      'suggestedAudioTags' => [],
      'agentOutputAudioFormat' => $ttsOutputFormat,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1,
      'similarityBoost' => 0.8,
      'cloneStrength' => 0.9,
      'gainDb' => 5.35,
      'textNormalisationType' => $textNormalisationType,
      'pronunciationDictionaryLocators' => [],
      'enablePhonemeTags' => true,
      'audioEffects' => $effectsSpecOutput
    ]);

    $clientEvent = \ElevenLabs\Types\ClientEvent::ConversationInitiationMetadata->value;

    $fileInputConfig = new \ElevenLabs\Types\FileInputConfig([
      'enabled' => true,
      'maxFilesInMemory' => 10,
      'maxFilesPerConversation' => 10
    ]);

    $dtmfInputConfig = new \ElevenLabs\Types\DtmfInputConfig([
      'dtmfInputTimeout' => 2,
      'hashTerminator' => true,
      'redactInput' => false
    ]);

    $backgroundSoundSourceType = \ElevenLabs\Types\BackgroundSoundSourceType::Preset->value;

    $backgroundSoundPresetId = \ElevenLabs\Types\BackgroundSoundPresetId::Office2->value;

    $backgroundSoundConfig = new \ElevenLabs\Types\BackgroundSoundConfig([
      'sourceType' => $backgroundSoundSourceType,
      'sourceId' => $backgroundSoundPresetId,
      'volume' => 0.15,
      'crossfadeLoop' => true
    ]);

    $conversationConfigOutput = new \ElevenLabs\Types\ConversationConfigOutput([
      'textOnly' => false,
      'maxDurationSeconds' => 600,
      'maxDurationWarningSeconds' => 9,
      'clientEvents' => [],
      'fileInput' => $fileInputConfig,
      'monitoringEnabled' => false,
      'monitoringEvents' => [],
      'dtmfInputSettings' => $dtmfInputConfig,
      'backgroundSound' => $backgroundSoundConfig,
      'sourceAttribution' => false
    ]);

    $asrConversationalConfigOverride = new \ElevenLabs\Types\AsrConversationalConfigOverride([
      'keywords' => []
    ]);

    $softTimeoutConfigOverride = new \ElevenLabs\Types\SoftTimeoutConfigOverride([
      'message' => 'message',
      'additionalSoftTimeoutMessages' => []
    ]);

    $turnConfigOverride = new \ElevenLabs\Types\TurnConfigOverride([
      'softTimeoutConfig' => $softTimeoutConfigOverride,
      'noisyEnvironmentMessage' => 'noisy_environment_message'
    ]);

    $ttsConversationalConfigOverride = new \ElevenLabs\Types\TtsConversationalConfigOverride([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'voice_id',
      'supportedVoices' => [],
      'stability' => 4.59,
      'speed' => 6.04,
      'similarityBoost' => 4.81,
      'cloneStrength' => 2.65,
      'gainDb' => 2.71,
      'pronunciationDictionaryLocators' => []
    ]);

    $conversationConfigOverride = new \ElevenLabs\Types\ConversationConfigOverride([
      'textOnly' => true,
      'maxDurationSeconds' => 7
    ]);

    $llm = \ElevenLabs\Types\Llm::Gpt4OMini->value;

    $llmReasoningEffort = \ElevenLabs\Types\LlmReasoningEffort::None->value;

    $knowledgeBaseDocumentType = \ElevenLabs\Types\KnowledgeBaseDocumentType::File->value;

    $documentUsageModeEnum = \ElevenLabs\Types\DocumentUsageModeEnum::Prompt->value;

    $knowledgeBaseLocator = new \ElevenLabs\Types\KnowledgeBaseLocator([
      'type' => $knowledgeBaseDocumentType,
      'name' => 'name',
      'id' => 'id',
      'usageMode' => $documentUsageModeEnum
    ]);

    $promptAgentApiModelOverrideOutput = new \ElevenLabs\Types\PromptAgentApiModelOverrideOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'toolIds' => [],
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => [],
      'knowledgeBase' => []
    ]);

    $agentConfigOverrideOutput = new \ElevenLabs\Types\AgentConfigOverrideOutput([
      'firstMessage' => 'first_message',
      'language' => 'language',
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'prompt' => $promptAgentApiModelOverrideOutput
    ]);

    $conversationConfigClientOverrideOutput = new \ElevenLabs\Types\ConversationConfigClientOverrideOutput(
      [
        'asr' => $asrConversationalConfigOverride,
        'turn' => $turnConfigOverride,
        'tts' => $ttsConversationalConfigOverride,
        'conversation' => $conversationConfigOverride,
        'agent' => $agentConfigOverrideOutput
      ]
    );

    $languagePresetTranslation = new \ElevenLabs\Types\LanguagePresetTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $languagePresetOutput = new \ElevenLabs\Types\LanguagePresetOutput([
      'overrides' => $conversationConfigClientOverrideOutput,
      'firstMessageTranslation' => $languagePresetTranslation,
      'softTimeoutTranslation' => $languagePresetTranslation,
      'noisyEnvironmentMessageTranslation' => $languagePresetTranslation
    ]);

    $vadConfig = new \ElevenLabs\Types\VadConfig();

    $verbosity = \ElevenLabs\Types\Verbosity::Auto->value;

    $outputFormat = \ElevenLabs\Types\OutputFormat::Mp32205032->value;

    $interactionBudget = \ElevenLabs\Types\InteractionBudget::Realtime->value;

    $behaviorOverride = new \ElevenLabs\Types\BehaviorOverride([
      'verbosity' => $verbosity,
      'outputFormat' => $outputFormat,
      'interactionBudget' => $interactionBudget
    ]);

    $subAgentOutputExecutionMode = \ElevenLabs\Types\SubAgentOutputExecutionMode::Immediate->value;

    $objectJsonSchemaPropertyOutputType =
      \ElevenLabs\Types\ObjectJsonSchemaPropertyOutputType::Object->value;

    $literalJsonSchemaPropertyType = \ElevenLabs\Types\Type12::Boolean->value;

    $allowedValues = new \ElevenLabs\Types\AllowedValues([
      'dynamicVariable' => 'dynamic_variable',
      'skipIfMissing' => false
    ]);

    $literalJsonSchemaPropertyConstantValue = 'reprehenderit';

    $objectJsonSchemaPropertyOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $requiredConstraint = new \ElevenLabs\Types\RequiredConstraint([
      'required' => []
    ]);

    $requiredConstraints = new \ElevenLabs\Types\RequiredConstraints([
      'anyOf' => [],
      'allOf' => []
    ]);

    $objectJsonSchemaPropertyOutputAdditionalProperties = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $objectJsonSchemaPropertyOutput = new \ElevenLabs\Types\ObjectJsonSchemaPropertyOutput([
      'description' => 'description',
      'dynamicVariable' => 'dynamic_variable',
      'constantValue' => [],
      'isOmitted' => true,
      'type' => $objectJsonSchemaPropertyOutputType,
      'required' => [],
      'properties' => [],
      'requiredConstraints' => $requiredConstraints,
      'additionalProperties' => $objectJsonSchemaPropertyOutputAdditionalProperties
    ]);

    $subAgentOutput = new \ElevenLabs\Types\SubAgentOutput([
      'executionMode' => $subAgentOutputExecutionMode,
      'timeoutSecs' => 60,
      'agentId' => 'agent_id',
      'branchId' => 'branch_id',
      'description' => 'description',
      'parameters' => $objectJsonSchemaPropertyOutput
    ]);

    $selfSubagentExecutionMode = \ElevenLabs\Types\SelfSubagentExecutionMode::Immediate->value;

    $selfSubagent = new \ElevenLabs\Types\SelfSubagent([
      'executionMode' => $selfSubagentExecutionMode,
      'timeoutSecs' => 60,
      'description' => 'description'
    ]);

    $subagentConfigOutputPreToolSpeech =
      \ElevenLabs\Types\SubagentConfigOutputPreToolSpeech::Force->value;

    $subagentConfigOutput = new \ElevenLabs\Types\SubagentConfigOutput([
      'agents' => [],
      'selfSubagent' => $selfSubagent,
      'preToolSpeech' => $subagentConfigOutputPreToolSpeech
    ]);

    $llmServiceTier = \ElevenLabs\Types\LlmServiceTier::Standard->value;

    $systemToolConfigOutputType = \ElevenLabs\Types\SystemToolConfigOutputType::System->value;

    $toolInterruptionMode = \ElevenLabs\Types\ToolInterruptionMode::Allow->value;

    $preToolSpeechMode = \ElevenLabs\Types\PreToolSpeechMode::Auto->value;

    $dynamicVariableAssignmentSource =
      \ElevenLabs\Types\DynamicVariableAssignmentSource::Response->value;

    $dynamicVariableAssignment = new \ElevenLabs\Types\DynamicVariableAssignment([
      'source' => $dynamicVariableAssignmentSource,
      'dynamicVariable' => 'dynamic_variable',
      'valuePath' => 'value_path',
      'sanitize' => true,
      'preserveNativeType' => false
    ]);

    $toolCallSoundType = \ElevenLabs\Types\ToolCallSoundType::Typing->value;

    $toolCallSoundBehavior = \ElevenLabs\Types\ToolCallSoundBehavior::Auto->value;

    $toolErrorHandlingMode = \ElevenLabs\Types\ToolErrorHandlingMode::Auto->value;

    $largeResultHandling = new \ElevenLabs\Types\LargeResultHandling([
      'enabled' => false,
      'maxTextResultLength' => 244537,
      'maxVoiceResultLength' => 244626
    ]);

    $endCallToolConfigSystemToolType =
      \ElevenLabs\Types\EndCallToolConfigSystemToolType::EndCall->value;

    $endCallToolConfig = new \ElevenLabs\Types\EndCallToolConfig([
      'systemToolType' => $endCallToolConfigSystemToolType
    ]);
    $systemToolConfigOutputParams = \ElevenLabs\Types\SystemToolConfigOutputParams::endCall(
      $endCallToolConfig
    );

    $systemToolConfigOutput = new \ElevenLabs\Types\SystemToolConfigOutput([
      'type' => $systemToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => true,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'params' => $systemToolConfigOutputParams
    ]);

    $builtInToolsOutput = new \ElevenLabs\Types\BuiltInToolsOutput([
      'transferToAgent' => $systemToolConfigOutput,
      'updateState' => $systemToolConfigOutput,
      'endCall' => $systemToolConfigOutput,
      'languageDetection' => $systemToolConfigOutput,
      'transferToNumber' => $systemToolConfigOutput,
      'skipTurn' => $systemToolConfigOutput,
      'playKeypadTouchTone' => $systemToolConfigOutput,
      'voicemailDetection' => $systemToolConfigOutput
    ]);

    $customLlmApiKey = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmMtlsAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmapiType = \ElevenLabs\Types\CustomLlmapiType::ChatCompletions->value;

    $customLlm = new \ElevenLabs\Types\CustomLlm([
      'url' => 'url',
      'modelId' => 'model_id',
      'apiKey' => $customLlmApiKey,
      'authConnection' => $customLlmAuthConnection,
      'mtlsAuthConnection' => $customLlmMtlsAuthConnection,
      'requestHeaders' => [],
      'apiVersion' => 'api_version',
      'apiType' => $customLlmapiType
    ]);

    $embeddingModelEnum = \ElevenLabs\Types\EmbeddingModelEnum::E5Mistral7BInstruct->value;

    $searchStrategy = \ElevenLabs\Types\SearchStrategy::Cat->value;

    $knowledgeBaseToolInfo = new \ElevenLabs\Types\KnowledgeBaseToolInfo([
      'enabledStrategies' => []
    ]);

    $ragConfigOutput = new \ElevenLabs\Types\RagConfigOutput([
      'enabled' => true,
      'embeddingModel' => $embeddingModelEnum,
      'maxVectorDistance' => 0.5,
      'maxDocumentsLength' => 50000,
      'maxRetrievedRagChunksCount' => 5,
      'numCandidates' => 4886,
      'queryRewritePromptOverride' => 'query_rewrite_prompt_override',
      'knowledgeBaseToolInfo' => $knowledgeBaseToolInfo,
      'includeSourceUrls' => true
    ]);

    $backupLlmDefaultPreference = \ElevenLabs\Types\BackupLlmDefaultPreference::Default_->value;

    $backupLlmDefault = new \ElevenLabs\Types\BackupLlmDefault([
      'preference' => $backupLlmDefaultPreference
    ]);
    $promptAgentApiModelOutputBackupLlmConfig = \ElevenLabs\Types\PromptAgentApiModelOutputBackupLlmConfig::default(
      $backupLlmDefault
    );

    $webhookToolConfigOutputType = \ElevenLabs\Types\WebhookToolConfigOutputType::Webhook->value;

    $dynamicVariablesConfig = new \ElevenLabs\Types\DynamicVariablesConfig([
      'dynamicVariablePlaceholders' => []
    ]);

    $toolExecutionMode = \ElevenLabs\Types\ToolExecutionMode::Immediate->value;

    $webhookToolApiSchemaConfigOutputRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $webhookToolApiSchemaConfigOutputMethod =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputMethod::Get->value;

    $literalJsonSchemaProperty = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutput = new \ElevenLabs\Types\QueryParamsJsonSchemaOutput([
      'properties' => [],
      'required' => []
    ]);

    $responseFilterMode = \ElevenLabs\Types\ResponseFilterMode::All->value;

    $responseFilterContentType =
      \ElevenLabs\Types\ResponseFilterContentType::ApplicationJson->value;

    $responseFilter = new \ElevenLabs\Types\ResponseFilter([
      'mode' => $responseFilterMode,
      'filters' => [],
      'contentType' => $responseFilterContentType
    ]);

    $webhookToolApiSchemaConfigOutputContentType =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputContentType::ApplicationJson->value;

    $webhookToolApiSchemaConfigOutputAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $webhookToolApiSchemaConfigOutput = new \ElevenLabs\Types\WebhookToolApiSchemaConfigOutput([
      'requestHeaders' => [],
      'url' => 'url',
      'method' => $webhookToolApiSchemaConfigOutputMethod,
      'pathParamsSchema' => [],
      'queryParamsSchema' => $queryParamsJsonSchemaOutput,
      'requestBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseFilter' => $responseFilter,
      'contentType' => $webhookToolApiSchemaConfigOutputContentType,
      'authResolvedParams' => [],
      'authConnection' => $webhookToolApiSchemaConfigOutputAuthConnection
    ]);

    $webhookToolConfigOutput = new \ElevenLabs\Types\WebhookToolConfigOutput([
      'type' => $webhookToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => false,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'dynamicVariables' => $dynamicVariablesConfig,
      'executionMode' => $toolExecutionMode,
      'apiSchema' => $webhookToolApiSchemaConfigOutput,
      'followRedirects' => false,
      'followRedirectsAllowedDomains' => []
    ]);
    $promptAgentApiModelOutputToolsItem = \ElevenLabs\Types\PromptAgentApiModelOutputToolsItem::webhook(
      $webhookToolConfigOutput
    );

    $promptAgentApiModelOutput = new \ElevenLabs\Types\PromptAgentApiModelOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'serviceTier' => $llmServiceTier,
      'thinkingBudget' => 7,
      'enableReasoningSummary' => true,
      'temperature' => 4.87,
      'maxTokens' => -1,
      'toolIds' => [],
      'toolIdsStrict' => true,
      'builtInTools' => $builtInToolsOutput,
      'enableParallelToolCalls' => true,
      'mcpServerIds' => [],
      'nativeMcpServerIds' => [],
      'knowledgeBase' => [],
      'customLlm' => $customLlm,
      'ignoreDefaultPersonality' => true,
      'rag' => $ragConfigOutput,
      'timezone' => 'timezone',
      'backupLlmConfig' => $promptAgentApiModelOutputBackupLlmConfig,
      'cascadeTimeoutSeconds' => 4,
      'tools' => []
    ]);

    $agentConfig = new \ElevenLabs\Types\AgentConfig([
      'firstMessage' => 'first_message',
      'language' => 'en',
      'hinglishMode' => true,
      'dynamicVariables' => [],
      'disableFirstMessageInterruptions' => false,
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'textBehaviorOverrides' => [],
      'subagentConfig' => $subagentConfigOutput,
      'prompt' => $promptAgentApiModelOutput
    ]);

    $conversationalConfig = new \ElevenLabs\Types\ConversationalConfig([
      'asr' => $asrConversationalConfig,
      'turn' => $turnConfig,
      'tts' => $ttsConversationalConfigOutput,
      'conversation' => $conversationConfigOutput,
      'languagePresets' => [],
      'vad' => $vadConfig,
      'agent' => $agentConfig
    ]);

    $promptEvaluationCriteriaType = \ElevenLabs\Types\PromptEvaluationCriteriaType::Prompt->value;

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $criteriaScoringMode = \ElevenLabs\Types\CriteriaScoringMode::Binary->value;

    $promptEvaluationCriteria = new \ElevenLabs\Types\PromptEvaluationCriteria([
      'id' => 'id',
      'name' => 'name',
      'type' => $promptEvaluationCriteriaType,
      'conversationGoalPrompt' => 'conversation_goal_prompt',
      'useKnowledgeBase' => false,
      'scope' => $analysisScope,
      'llm' => $llm,
      'scoringMode' => $criteriaScoringMode,
      'maxScore' => 100,
      'scoreInstructions' => 'score_instructions'
    ]);

    $evaluationSettingsInput = new \ElevenLabs\Types\EvaluationSettingsInput([
      'criteria' => []
    ]);

    $embedVariant = \ElevenLabs\Types\EmbedVariant::Tiny->value;

    $widgetPlacement = \ElevenLabs\Types\WidgetPlacement::TopLeft->value;

    $widgetExpandable = \ElevenLabs\Types\WidgetExpandable::Never->value;

    $orbAvatarType = \ElevenLabs\Types\OrbAvatarType::Orb->value;

    $orbAvatar = new \ElevenLabs\Types\OrbAvatar([
      'type' => $orbAvatarType,
      'color1' => '#2792dc',
      'color2' => '#9ce6e6'
    ]);
    $widgetConfigAvatar = \ElevenLabs\Types\WidgetConfigAvatar::orb($orbAvatar);

    $widgetFeedbackMode = \ElevenLabs\Types\WidgetFeedbackMode::None->value;

    $widgetEndFeedbackType = \ElevenLabs\Types\WidgetEndFeedbackType::Rating->value;

    $widgetEndFeedbackConfig = new \ElevenLabs\Types\WidgetEndFeedbackConfig([
      'type' => $widgetEndFeedbackType
    ]);

    $allowlistItem = new \ElevenLabs\Types\AllowlistItem([
      'hostname' => 'hostname'
    ]);

    $widgetStartCollapsed = \ElevenLabs\Types\WidgetStartCollapsed::Never->value;

    $widgetConfigSyntaxHighlightTheme =
      \ElevenLabs\Types\WidgetConfigSyntaxHighlightTheme::Light->value;

    $widgetTextContents = new \ElevenLabs\Types\WidgetTextContents([
      'mainLabel' => 'main_label',
      'startCall' => 'start_call',
      'startChat' => 'start_chat',
      'newCall' => 'new_call',
      'resumeCall' => 'resume_call',
      'endCall' => 'end_call',
      'endChat' => 'end_chat',
      'muteMicrophone' => 'mute_microphone',
      'changeLanguage' => 'change_language',
      'collapse' => 'collapse',
      'expand' => 'expand',
      'expandWidget' => 'expand_widget',
      'collapseWidget' => 'collapse_widget',
      'dismiss' => 'dismiss',
      'openChat' => 'open_chat',
      'copied' => 'copied',
      'acceptTerms' => 'accept_terms',
      'dismissTerms' => 'dismiss_terms',
      'endChatConfirmationTitle' => 'end_chat_confirmation_title',
      'endChatConfirmationDescription' => 'end_chat_confirmation_description',
      'endCallConfirmationTitle' => 'end_call_confirmation_title',
      'endCallConfirmationDescription' => 'end_call_confirmation_description',
      'endCallConfirm' => 'end_call_confirm',
      'cancelEndConfirmation' => 'cancel_end_confirmation',
      'listeningStatus' => 'listening_status',
      'speakingStatus' => 'speaking_status',
      'connectingStatus' => 'connecting_status',
      'reconnectingStatus' => 'reconnecting_status',
      'chattingStatus' => 'chatting_status',
      'queueWaitingStatus' => 'queue_waiting_status',
      'queueWaitingStatusShort' => 'queue_waiting_status_short',
      'inputLabel' => 'input_label',
      'inputPlaceholder' => 'input_placeholder',
      'inputPlaceholderTextOnly' => 'input_placeholder_text_only',
      'inputPlaceholderNewConversation' => 'input_placeholder_new_conversation',
      'userEndedConversation' => 'user_ended_conversation',
      'agentEndedConversation' => 'agent_ended_conversation',
      'conversationId' => 'conversation_id',
      'errorOccurred' => 'error_occurred',
      'queueTimedOut' => 'queue_timed_out',
      'copyId' => 'copy_id',
      'initiateFeedback' => 'initiate_feedback',
      'requestFollowUpFeedback' => 'request_follow_up_feedback',
      'thanksForFeedback' => 'thanks_for_feedback',
      'thanksForFeedbackDetails' => 'thanks_for_feedback_details',
      'followUpFeedbackPlaceholder' => 'follow_up_feedback_placeholder',
      'submit' => 'submit',
      'goBack' => 'go_back',
      'sendMessage' => 'send_message',
      'textMode' => 'text_mode',
      'voiceMode' => 'voice_mode',
      'voiceModeLabel' => 'voice_mode_label',
      'textModeLabel' => 'text_mode_label',
      'switchedToTextMode' => 'switched_to_text_mode',
      'switchedToVoiceMode' => 'switched_to_voice_mode',
      'copy' => 'copy',
      'download' => 'download',
      'wrap' => 'wrap',
      'agentWorking' => 'agent_working',
      'agentDone' => 'agent_done',
      'agentError' => 'agent_error',
      'attachFile' => 'attach_file',
      'removeFile' => 'remove_file',
      'fileUploadError' => 'file_upload_error',
      'fileTypeUnsupported' => 'file_type_unsupported',
      'fileTooLarge' => 'file_too_large',
      'fileLimitReached' => 'file_limit_reached',
      'typingIndicator' => 'typing_indicator',
      'thinkingStatus' => 'thinking_status',
      'richContentUnavailable' => 'rich_content_unavailable',
      'carouselPrevious' => 'carousel_previous',
      'carouselNext' => 'carousel_next',
      'newMessage' => 'new_message',
      'newMessages' => 'new_messages'
    ]);

    $widgetStyles = new \ElevenLabs\Types\WidgetStyles([
      'base' => 'base',
      'baseHover' => 'base_hover',
      'baseActive' => 'base_active',
      'baseBorder' => 'base_border',
      'baseSubtle' => 'base_subtle',
      'basePrimary' => 'base_primary',
      'baseError' => 'base_error',
      'accent' => 'accent',
      'accentHover' => 'accent_hover',
      'accentActive' => 'accent_active',
      'accentBorder' => 'accent_border',
      'accentSubtle' => 'accent_subtle',
      'accentPrimary' => 'accent_primary',
      'launcherBase' => 'launcher_base',
      'launcherBaseHover' => 'launcher_base_hover',
      'launcherBaseActive' => 'launcher_base_active',
      'launcherBaseBorder' => 'launcher_base_border',
      'launcherBaseSubtle' => 'launcher_base_subtle',
      'launcherBasePrimary' => 'launcher_base_primary',
      'launcherAccent' => 'launcher_accent',
      'launcherAccentHover' => 'launcher_accent_hover',
      'launcherAccentActive' => 'launcher_accent_active',
      'launcherAccentPrimary' => 'launcher_accent_primary',
      'overlayPadding' => 6.93,
      'buttonRadius' => 4.17,
      'inputRadius' => 7.38,
      'bubbleRadius' => 0.95,
      'sheetRadius' => 6.61,
      'compactSheetRadius' => 1.41,
      'dropdownSheetRadius' => 3.51
    ]);

    $widgetLayout = \ElevenLabs\Types\WidgetLayout::Default_->value;

    $widgetTextContentsTranslation = new \ElevenLabs\Types\WidgetTextContentsTranslation([
      'source' => [],
      'text' => []
    ]);

    $widgetTermsTranslation = new \ElevenLabs\Types\WidgetTermsTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $widgetLanguagePreset = new \ElevenLabs\Types\WidgetLanguagePreset([
      'textContents' => $widgetTextContents,
      'textContentsTranslation' => $widgetTextContentsTranslation,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'termsTranslation' => $widgetTermsTranslation
    ]);

    $widgetConfig = new \ElevenLabs\Types\WidgetConfig([
      'variant' => $embedVariant,
      'placement' => $widgetPlacement,
      'expandable' => $widgetExpandable,
      'avatar' => $widgetConfigAvatar,
      'feedbackMode' => $widgetFeedbackMode,
      'endFeedback' => $widgetEndFeedbackConfig,
      'bgColor' => '#ffffff',
      'textColor' => '#000000',
      'btnColor' => '#000000',
      'btnTextColor' => '#ffffff',
      'borderColor' => '#e1e1e1',
      'focusColor' => '#000000',
      'borderRadius' => 3,
      'btnRadius' => 3,
      'actionText' => 'action_text',
      'startCallText' => 'start_call_text',
      'endCallText' => 'end_call_text',
      'expandText' => 'expand_text',
      'listeningText' => 'listening_text',
      'speakingText' => 'speaking_text',
      'shareablePageText' => 'shareable_page_text',
      'shareablePageShowTerms' => true,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'showAvatarWhenCollapsed' => true,
      'disableBanner' => false,
      'overrideLink' => 'override_link',
      'markdownLinkAllowedHosts' => [],
      'markdownLinkIncludeWww' => true,
      'markdownLinkAllowHttp' => true,
      'micMutingEnabled' => true,
      'transcriptEnabled' => true,
      'textInputEnabled' => true,
      'conversationModeToggleEnabled' => false,
      'defaultExpanded' => true,
      'alwaysExpanded' => true,
      'dismissible' => true,
      'startCollapsed' => $widgetStartCollapsed,
      'showAgentStatus' => true,
      'showConversationId' => true,
      'stripAudioTags' => true,
      'syntaxHighlightTheme' => $widgetConfigSyntaxHighlightTheme,
      'textContents' => $widgetTextContents,
      'styles' => $widgetStyles,
      'showResizeButton' => true,
      'endConfirmationEnabled' => true,
      'mobileFullscreen' => true,
      'transcriptSpeechSyncEnabled' => true,
      'layout' => $widgetLayout,
      'languageSelector' => true,
      'supportsTextOnly' => true,
      'customAvatarPath' => 'custom_avatar_path',
      'languagePresets' => []
    ]);

    $analysisPropertyType = \ElevenLabs\Types\AnalysisPropertyType::Boolean->value;

    $analysisPropertyConstantValue = 'cillum proiden';

    $analysisProperty = new \ElevenLabs\Types\AnalysisProperty([
      'type' => $analysisPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => false,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $analysisPropertyConstantValue,
      'isOmitted' => true,
      'name' => 'name',
      'llm' => $llm
    ]);

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $attachedUserEvaluationRefSource =
      \ElevenLabs\Types\AttachedUserEvaluationRefSource::User->value;

    $attachedUserEvaluationRef = new \ElevenLabs\Types\AttachedUserEvaluationRef([
      'source' => $attachedUserEvaluationRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'additionalVersionIds' => [],
      'scope' => $analysisScope,
      'weight' => 1.74
    ]);
    $agentAnalysisItemsInputEvaluationCriteriaItem = \ElevenLabs\Types\AgentAnalysisItemsInputEvaluationCriteriaItem::user(
      $attachedUserEvaluationRef
    );

    $attachedUserDataCollectionRefSource =
      \ElevenLabs\Types\AttachedUserDataCollectionRefSource::User->value;

    $attachedUserDataCollectionRef = new \ElevenLabs\Types\AttachedUserDataCollectionRef([
      'source' => $attachedUserDataCollectionRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'scope' => $analysisScope
    ]);
    $agentAnalysisItemsInputDataCollectionItem = \ElevenLabs\Types\AgentAnalysisItemsInputDataCollectionItem::user(
      $attachedUserDataCollectionRef
    );

    $agentAnalysisItemsInput = new \ElevenLabs\Types\AgentAnalysisItemsInput([
      'evaluationCriteria' => [],
      'dataCollection' => []
    ]);

    $asrConversationalConfigOverrideConfig = new \ElevenLabs\Types\AsrConversationalConfigOverrideConfig(
      [
        'keywords' => false
      ]
    );

    $softTimeoutConfigOverrideConfig = new \ElevenLabs\Types\SoftTimeoutConfigOverrideConfig([
      'message' => true,
      'additionalSoftTimeoutMessages' => true
    ]);

    $turnConfigOverrideConfig = new \ElevenLabs\Types\TurnConfigOverrideConfig([
      'softTimeoutConfig' => $softTimeoutConfigOverrideConfig,
      'noisyEnvironmentMessage' => true
    ]);

    $ttsConversationalConfigOverrideConfig = new \ElevenLabs\Types\TtsConversationalConfigOverrideConfig(
      [
        'modelId' => true,
        'voiceId' => false,
        'supportedVoices' => false,
        'stability' => true,
        'speed' => true,
        'similarityBoost' => true,
        'cloneStrength' => true,
        'gainDb' => true,
        'pronunciationDictionaryLocators' => false
      ]
    );

    $conversationConfigOverrideConfig = new \ElevenLabs\Types\ConversationConfigOverrideConfig([
      'textOnly' => true,
      'maxDurationSeconds' => false
    ]);

    $promptAgentApiModelOverrideConfig = new \ElevenLabs\Types\PromptAgentApiModelOverrideConfig([
      'prompt' => true,
      'llm' => false,
      'reasoningEffort' => false,
      'toolIds' => false,
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => true,
      'knowledgeBase' => false
    ]);

    $agentConfigOverrideConfig = new \ElevenLabs\Types\AgentConfigOverrideConfig([
      'firstMessage' => true,
      'language' => false,
      'maxConversationDurationMessage' => true,
      'prompt' => $promptAgentApiModelOverrideConfig
    ]);

    $conversationConfigClientOverrideConfigInput = new \ElevenLabs\Types\ConversationConfigClientOverrideConfigInput(
      [
        'asr' => $asrConversationalConfigOverrideConfig,
        'turn' => $turnConfigOverrideConfig,
        'tts' => $ttsConversationalConfigOverrideConfig,
        'conversation' => $conversationConfigOverrideConfig,
        'agent' => $agentConfigOverrideConfig
      ]
    );

    $conversationInitiationClientDataConfigInput = new \ElevenLabs\Types\ConversationInitiationClientDataConfigInput(
      [
        'conversationConfigOverride' => $conversationConfigClientOverrideConfigInput,
        'customLlmExtraBody' => false,
        'enableConversationInitiationClientDataFromWebhook' => true,
        'enableStartingWorkflowNodeIdFromClient' => false,
        'enableProcedureIdsFromClient' => false
      ]
    );

    $conversationInitiationClientDataWebhookRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $conversationInitiationClientDataWebhook = new \ElevenLabs\Types\ConversationInitiationClientDataWebhook(
      [
        'url' => 'url',
        'requestHeaders' => []
      ]
    );

    $webhookEventType = \ElevenLabs\Types\WebhookEventType::Transcript->value;

    $webhookTranscriptFormat = \ElevenLabs\Types\WebhookTranscriptFormat::Json->value;

    $convAiWebhooks = new \ElevenLabs\Types\ConvAiWebhooks([
      'postCallWebhookId' => 'post_call_webhook_id',
      'events' => [],
      'transcriptFormat' => $webhookTranscriptFormat,
      'includeEnvelope' => true,
      'excludeTranscript' => false,
      'litePayload' => false,
      'audioAsUrl' => true,
      'sendAudio' => true
    ]);

    $agentWorkspaceOverridesInput = new \ElevenLabs\Types\AgentWorkspaceOverridesInput([
      'conversationInitiationClientDataWebhook' => $conversationInitiationClientDataWebhook,
      'webhooks' => $convAiWebhooks
    ]);

    $attachedTestModel = new \ElevenLabs\Types\AttachedTestModel([
      'testId' => 'test_id',
      'workflowNodeId' => 'workflow_node_id'
    ]);

    $agentTestingSettings = new \ElevenLabs\Types\AgentTestingSettings([
      'attachedTests' => []
    ]);

    $guardrailsV1InputVersion = \ElevenLabs\Types\GuardrailsV1InputVersion::One->value;

    $focusGuardrail = new \ElevenLabs\Types\FocusGuardrail([
      'isEnabled' => true
    ]);

    $promptInjectionGuardrail = new \ElevenLabs\Types\PromptInjectionGuardrail([
      'isEnabled' => true
    ]);

    $syntheticVoiceGuardrail = new \ElevenLabs\Types\SyntheticVoiceGuardrail([
      'isEnabled' => true
    ]);

    $humanVoiceGuardrail = new \ElevenLabs\Types\HumanVoiceGuardrail([
      'isEnabled' => true
    ]);

    $guardrailExecutionMode = \ElevenLabs\Types\GuardrailExecutionMode::Streaming->value;

    $contentThresholdGuardrailThreshold = \ElevenLabs\Types\Threshold2::Low->value;

    $contentThresholdGuardrail = new \ElevenLabs\Types\ContentThresholdGuardrail([
      'isEnabled' => true,
      'threshold' => $contentThresholdGuardrailThreshold
    ]);

    $contentConfig = new \ElevenLabs\Types\ContentConfig([
      'sexual' => $contentThresholdGuardrail,
      'violence' => $contentThresholdGuardrail,
      'harassment' => $contentThresholdGuardrail,
      'selfHarm' => $contentThresholdGuardrail,
      'profanity' => $contentThresholdGuardrail,
      'religionOrPolitics' => $contentThresholdGuardrail,
      'medicalAndLegalInformation' => $contentThresholdGuardrail
    ]);

    $endCallTriggerActionType = \ElevenLabs\Types\EndCallTriggerActionType::EndCall->value;

    $endCallTriggerAction = new \ElevenLabs\Types\EndCallTriggerAction([
      'type' => $endCallTriggerActionType
    ]);
    $contentGuardrailInputTriggerAction = \ElevenLabs\Types\ContentGuardrailInputTriggerAction::endCall(
      $endCallTriggerAction
    );

    $contentGuardrailInput = new \ElevenLabs\Types\ContentGuardrailInput([
      'executionMode' => $guardrailExecutionMode,
      'config' => $contentConfig,
      'triggerAction' => $contentGuardrailInputTriggerAction
    ]);

    $customGuardrailConfigModel =
      \ElevenLabs\Types\CustomGuardrailConfigModel::Gemini25FlashLite->value;

    $customGuardrailConfigTriggerAction = \ElevenLabs\Types\CustomGuardrailConfigTriggerAction::endCall(
      $endCallTriggerAction
    );

    $customGuardrailConfig = new \ElevenLabs\Types\CustomGuardrailConfig([
      'isEnabled' => false,
      'name' => 'name',
      'prompt' => 'prompt',
      'executionMode' => $guardrailExecutionMode,
      'model' => $customGuardrailConfigModel,
      'serviceTier' => $llmServiceTier,
      'historyMessageCount' => 18,
      'triggerAction' => $customGuardrailConfigTriggerAction,
      'includeRationale' => true,
      'evaluateFullResponseOnly' => false
    ]);

    $customGuardrailsConfigInput = new \ElevenLabs\Types\CustomGuardrailsConfigInput([
      'configs' => []
    ]);

    $customGuardrailInput = new \ElevenLabs\Types\CustomGuardrailInput([
      'config' => $customGuardrailsConfigInput
    ]);

    $guardrailsV1Input = new \ElevenLabs\Types\GuardrailsV1Input([
      'version' => $guardrailsV1InputVersion,
      'focus' => $focusGuardrail,
      'promptInjection' => $promptInjectionGuardrail,
      'syntheticVoice' => $syntheticVoiceGuardrail,
      'humanVoice' => $humanVoiceGuardrail,
      'content' => $contentGuardrailInput,
      'custom' => $customGuardrailInput
    ]);

    $authSettings = new \ElevenLabs\Types\AuthSettings([
      'enableAuth' => true,
      'allowlist' => [],
      'requireOriginHeader' => false,
      'shareableToken' => 'shareable_token'
    ]);

    $agentCallLimits = new \ElevenLabs\Types\AgentCallLimits([
      'agentConcurrencyLimit' => -1,
      'dailyLimit' => 100000,
      'burstingEnabled' => true
    ]);

    $agentHoldAudioConfig = new \ElevenLabs\Types\AgentHoldAudioConfig([
      'audioPath' => 'audio_path',
      'audioUrl' => 'audio_url',
      'originalFilename' => 'original_filename',
      'durationSecs' => 4.12,
      'sizeBytes' => 4
    ]);

    $agentQueueingConfig = new \ElevenLabs\Types\AgentQueueingConfig([
      'enabled' => true,
      'waitTimeoutSeconds' => 180,
      'holdAudio' => $agentHoldAudioConfig
    ]);

    $configEntityType = \ElevenLabs\Types\ConfigEntityType::Name->value;

    $conversationHistoryRedactionConfig = new \ElevenLabs\Types\ConversationHistoryRedactionConfig([
      'enabled' => false,
      'entities' => [],
      'excludedDataCollectionIds' => []
    ]);

    $userMemoryScale = \ElevenLabs\Types\UserMemoryScale::Minimal->value;

    $identityVerificationMethod = \ElevenLabs\Types\IdentityVerificationMethod::Unverified->value;

    $identityPolicyRule = new \ElevenLabs\Types\IdentityPolicyRule([
      'verificationMethod' => $identityVerificationMethod
    ]);

    $identityPolicyInput = new \ElevenLabs\Types\IdentityPolicyInput([
      'rules' => [$identityPolicyRule]
    ]);

    $userMemorySettingsInput = new \ElevenLabs\Types\UserMemorySettingsInput([
      'enabled' => false,
      'scale' => $userMemoryScale,
      'identityPolicy' => $identityPolicyInput
    ]);

    $privacyConfigInput = new \ElevenLabs\Types\PrivacyConfigInput([
      'recordVoice' => true,
      'retentionDays' => -1,
      'deleteTranscriptAndPii' => true,
      'deleteAudio' => false,
      'applyToExistingConversations' => true,
      'zeroRetentionMode' => true,
      'conversationHistoryRedaction' => $conversationHistoryRedactionConfig,
      'userMemory' => $userMemorySettingsInput
    ]);

    $agentTrustContext = \ElevenLabs\Types\AgentTrustContext::Unknown->value;

    $topicDiscoverySettings = new \ElevenLabs\Types\TopicDiscoverySettings();

    $sentimentAnalysisSettings = new \ElevenLabs\Types\SentimentAnalysisSettings();

    $alertingMonitorConfig = new \ElevenLabs\Types\AlertingMonitorConfig([
      'enabled' => false,
      'threshold' => 0.02,
      'relativeIncreaseThreshold' => 5.95,
      'minFailureCount' => 5,
      'minHistoryBucketCount' => 4,
      'minSampleCount' => 10,
      'suspectTriggerThreshold' => 8,
      'autoResolveAfterInactiveMinutes' => 10
    ]);

    $alertingWebhookNotifierType = \ElevenLabs\Types\AlertingWebhookNotifierType::Webhook->value;

    $alertingWebhookNotifier = new \ElevenLabs\Types\AlertingWebhookNotifier([
      'type' => $alertingWebhookNotifierType,
      'webhookId' => 'webhook_id'
    ]);
    $alertingSettingsNotifiersItem = \ElevenLabs\Types\AlertingSettingsNotifiersItem::webhook(
      $alertingWebhookNotifier
    );

    $alertingSettings = new \ElevenLabs\Types\AlertingSettings([
      'monitorConfigs' => [],
      'autoResolveAfterInactiveMinutes' => 5,
      'environments' => ['environments'],
      'notifiers' => []
    ]);

    $agentPlatformSettingsRequestModel = new \ElevenLabs\Types\AgentPlatformSettingsRequestModel([
      'evaluation' => $evaluationSettingsInput,
      'widget' => $widgetConfig,
      'dataCollection' => [],
      'dataCollectionScopes' => [],
      'analysisItems' => $agentAnalysisItemsInput,
      'overrides' => $conversationInitiationClientDataConfigInput,
      'workspaceOverrides' => $agentWorkspaceOverridesInput,
      'testing' => $agentTestingSettings,
      'archived' => true,
      'guardrails' => $guardrailsV1Input,
      'summaryLanguage' => 'summary_language',
      'autoTranslateTranscriptToAppLanguage' => false,
      'auth' => $authSettings,
      'callLimits' => $agentCallLimits,
      'queueingConfig' => $agentQueueingConfig,
      'privacy' => $privacyConfigInput,
      'trustContext' => $agentTrustContext,
      'analysisLlm' => $llm,
      'topicDiscovery' => $topicDiscoverySettings,
      'sentimentAnalysis' => $sentimentAnalysisSettings,
      'alerting' => $alertingSettings
    ]);

    $workflowUnconditionalModelInputType =
      \ElevenLabs\Types\WorkflowUnconditionalModelInputType::Unconditional->value;

    $workflowUnconditionalModelInput = new \ElevenLabs\Types\WorkflowUnconditionalModelInput([
      'label' => 'label',
      'type' => $workflowUnconditionalModelInputType
    ]);
    $workflowEdgeModelInputForwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputForwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $workflowEdgeModelInputBackwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputBackwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $positionInput = new \ElevenLabs\Types\PositionInput([
      'x' => 6.91,
      'y' => 3.66
    ]);

    $workflowEdgeModelInput = new \ElevenLabs\Types\WorkflowEdgeModelInput([
      'source' => 'source',
      'target' => 'target',
      'forwardCondition' => $workflowEdgeModelInputForwardCondition,
      'backwardCondition' => $workflowEdgeModelInputBackwardCondition,
      'reroutes' => []
    ]);

    $workflowStartNodeModelInputType =
      \ElevenLabs\Types\WorkflowStartNodeModelInputType::Start->value;

    $workflowStartNodeModelInput = new \ElevenLabs\Types\WorkflowStartNodeModelInput([
      'type' => $workflowStartNodeModelInputType,
      'label' => 'label',
      'position' => $positionInput,
      'edgeOrder' => []
    ]);
    $agentWorkflowRequestModelNodesValue = \ElevenLabs\Types\AgentWorkflowRequestModelNodesValue::start(
      $workflowStartNodeModelInput
    );

    $agentWorkflowRequestModel = new \ElevenLabs\Types\AgentWorkflowRequestModel([
      'edges' => [],
      'nodes' => [],
      'preventSubagentLoops' => true
    ]);

    $request = new \ElevenLabs\Agents\Requests\BodyCreateAgentV1ConvaiAgentsCreatePost([
      'enableVersioning' => true,
      'conversationConfig' => $conversationalConfig,
      'platformSettings' => $agentPlatformSettingsRequestModel,
      'workflow' => $agentWorkflowRequestModel,
      'name' => 'name',
      'tags' => []
    ]);
    $sdk->agents->create(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/create$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value",
          "name": "test-value",
          "conversation_config": {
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
                  "noisy_environment_detection": true,
                  "noisy_environment_message": "test-value"
              },
              "tts": {
                  "model_id": "eleven_turbo_v2",
                  "voice_id": "test-value",
                  "expressive_mode": true,
                  "agent_output_audio_format": "pcm_8000",
                  "optimize_streaming_latency": 0,
                  "stability": 0,
                  "speed": 0.7,
                  "similarity_boost": 0,
                  "clone_strength": 0,
                  "gain_db": -12,
                  "text_normalisation_type": "system_prompt",
                  "enable_phoneme_tags": true
              },
              "conversation": {
                  "text_only": true,
                  "max_duration_seconds": 1,
                  "max_duration_warning_seconds": 1,
                  "client_events": [
                      "conversation_initiation_metadata"
                  ],
                  "monitoring_enabled": true,
                  "monitoring_events": [
                      "conversation_initiation_metadata"
                  ],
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
                  "dynamic_variables": "test-value",
                  "disable_first_message_interruptions": true,
                  "max_conversation_duration_message": "test-value"
              }
          },
          "metadata": {
              "created_at_unix_secs": 1,
              "updated_at_unix_secs": 1
          },
          "platform_settings": {
              "evaluation": {
                  "criteria": [
                      {
                          "id": "test-value",
                          "name": "test-value",
                          "type": "prompt",
                          "conversation_goal_prompt": "test-value",
                          "use_knowledge_base": true,
                          "scope": "conversation",
                          "llm": "gpt-4o-mini",
                          "scoring_mode": "binary",
                          "max_score": 1,
                          "score_instructions": "test-value"
                      }
                  ]
              },
              "widget": {
                  "variant": "tiny",
                  "placement": "top-left",
                  "expandable": "never",
                  "feedback_mode": "none",
                  "bg_color": "test-value",
                  "text_color": "test-value",
                  "btn_color": "test-value",
                  "btn_text_color": "test-value",
                  "border_color": "test-value",
                  "focus_color": "test-value",
                  "border_radius": 1,
                  "btn_radius": 1,
                  "action_text": "test-value",
                  "start_call_text": "test-value",
                  "end_call_text": "test-value",
                  "expand_text": "test-value",
                  "listening_text": "test-value",
                  "speaking_text": "test-value",
                  "shareable_page_text": "test-value",
                  "shareable_page_show_terms": true,
                  "terms_text": "test-value",
                  "terms_html": "test-value",
                  "terms_key": "test-value",
                  "show_avatar_when_collapsed": true,
                  "disable_banner": true,
                  "override_link": "test-value",
                  "markdown_link_include_www": true,
                  "markdown_link_allow_http": true,
                  "mic_muting_enabled": true,
                  "transcript_enabled": true,
                  "text_input_enabled": true,
                  "conversation_mode_toggle_enabled": true,
                  "default_expanded": true,
                  "always_expanded": true,
                  "dismissible": true,
                  "start_collapsed": "never",
                  "show_agent_status": true,
                  "show_conversation_id": true,
                  "strip_audio_tags": true,
                  "syntax_highlight_theme": "light",
                  "show_resize_button": true,
                  "end_confirmation_enabled": true,
                  "mobile_fullscreen": true,
                  "transcript_speech_sync_enabled": true,
                  "layout": "default",
                  "language_selector": true,
                  "supports_text_only": true,
                  "custom_avatar_path": "test-value"
              },
              "data_collection": {
                  "key": {
                      "type": "boolean",
                      "description": "test-value",
                      "enum": [
                          "test-value"
                      ],
                      "is_system_provided": true,
                      "dynamic_variable": "test-value",
                      "allowed_values_dynamic_variable": "test-value",
                      "is_omitted": true,
                      "name": "test-value",
                      "llm": "gpt-4o-mini"
                  }
              },
              "data_collection_scopes": {
                  "key": "conversation"
              },
              "analysis_items": {
                  "evaluation_criteria": [
                      {
                          "source": "user",
                          "analysis_item_id": "test-value",
                          "version_id": "test-value",
                          "additional_version_ids": [
                              "test-value"
                          ],
                          "scope": "conversation",
                          "weight": 1
                      }
                  ]
              },
              "overrides": {
                  "custom_llm_extra_body": true,
                  "enable_conversation_initiation_client_data_from_webhook": true,
                  "enable_starting_workflow_node_id_from_client": true,
                  "enable_procedure_ids_from_client": true
              },
              "workspace_overrides": {
                  "conversation_initiation_client_data_webhook": {
                      "url": "test-value",
                      "request_headers": {
                          "key": "test-value"
                      }
                  }
              },
              "testing": {
                  "attached_tests": [
                      {
                          "test_id": "test-value",
                          "workflow_node_id": "test-value"
                      }
                  ]
              },
              "archived": true,
              "guardrails": {
                  "version": "1"
              },
              "summary_language": "test-value",
              "auto_translate_transcript_to_app_language": true,
              "auth": {
                  "enable_auth": true,
                  "require_origin_header": true,
                  "shareable_token": "test-value"
              },
              "call_limits": {
                  "agent_concurrency_limit": 1,
                  "daily_limit": 1,
                  "bursting_enabled": true
              },
              "queueing_config": {
                  "enabled": true,
                  "wait_timeout_seconds": 1800
              },
              "privacy": {
                  "record_voice": true,
                  "retention_days": 1,
                  "delete_transcript_and_pii": true,
                  "delete_audio": true,
                  "apply_to_existing_conversations": true,
                  "zero_retention_mode": true
              },
              "trust_context": "unknown",
              "analysis_llm": "gpt-4o-mini",
              "alerting": {
                  "auto_resolve_after_inactive_minutes": 1,
                  "environments": [
                      "test-value"
                  ]
              },
              "safety": {
                  "is_blocked_ivc": true,
                  "is_blocked_non_ivc": true,
                  "ignore_safety_evaluation": true
              }
          },
          "phone_numbers": [
              {
                  "phone_number": "test-value",
                  "label": "test-value",
                  "supports_inbound": true,
                  "supports_outbound": true,
                  "phone_number_id": "test-value",
                  "provider": "twilio"
              }
          ],
          "whatsapp_accounts": [
              {
                  "business_account_id": "test-value",
                  "phone_number_id": "test-value",
                  "business_account_name": "test-value",
                  "phone_number_name": "test-value",
                  "phone_number": "test-value",
                  "account_type": "cloud_api",
                  "assigned_agent_id": "test-value",
                  "enable_messaging": true,
                  "enable_audio_message_response": true,
                  "enable_typing_indicator": true,
                  "assigned_agent_name": "test-value",
                  "is_token_expired": true
              }
          ],
          "workflow": {
              "edges": {
                  "key": {
                      "source": "test-value",
                      "target": "test-value",
                      "forward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "backward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "reroutes": [
                          {
                              "x": 1,
                              "y": 1
                          }
                      ]
                  }
              },
              "nodes": {
                  "key": {
                      "type": "start",
                      "label": "test-value",
                      "position": {
                          "x": 1,
                          "y": 1
                      },
                      "edge_order": [
                          "test-value"
                      ]
                  }
              },
              "prevent_subagent_loops": true
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "tags": [
              "test-value"
          ],
          "version_id": "test-value",
          "branch_id": "test-value",
          "main_branch_id": "test-value",
          "procedures": {
              "key": {
                  "procedure_id": "test-value",
                  "version_id": "test-value",
                  "name": "test-value",
                  "type": "free_form",
                  "trigger": "test-value",
                  "referenced_tool_ids": [
                      "test-value"
                  ],
                  "referenced_kb_ids": [
                      "test-value"
                  ],
                  "referenced_procedure_ids": [
                      "test-value"
                  ],
                  "referenced_dynamic_variables": [
                      "test-value"
                  ],
                  "written_dynamic_variables": [
                      "test-value"
                  ],
                  "folder_parent_id": "test-value",
                  "visibility": {
                      "expression": {
                          "type": "string_literal",
                          "value": "test-value"
                      }
                  }
              }
          },
          "default_hold_audio_url": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->get(
      request: new \ElevenLabs\Agents\Requests\GetAgentsRequest([
        'versionId' => 'version_id',
        'branchId' => 'branch_id',
        'includeProcedureGeneratedWorkflowElements' => true
      ]),
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value",
          "name": "test-value",
          "conversation_config": {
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
                  "noisy_environment_detection": true,
                  "noisy_environment_message": "test-value"
              },
              "tts": {
                  "model_id": "eleven_turbo_v2",
                  "voice_id": "test-value",
                  "expressive_mode": true,
                  "agent_output_audio_format": "pcm_8000",
                  "optimize_streaming_latency": 0,
                  "stability": 0,
                  "speed": 0.7,
                  "similarity_boost": 0,
                  "clone_strength": 0,
                  "gain_db": -12,
                  "text_normalisation_type": "system_prompt",
                  "enable_phoneme_tags": true
              },
              "conversation": {
                  "text_only": true,
                  "max_duration_seconds": 1,
                  "max_duration_warning_seconds": 1,
                  "client_events": [
                      "conversation_initiation_metadata"
                  ],
                  "monitoring_enabled": true,
                  "monitoring_events": [
                      "conversation_initiation_metadata"
                  ],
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
                  "dynamic_variables": "test-value",
                  "disable_first_message_interruptions": true,
                  "max_conversation_duration_message": "test-value"
              }
          },
          "metadata": {
              "created_at_unix_secs": 1,
              "updated_at_unix_secs": 1
          },
          "platform_settings": {
              "evaluation": {
                  "criteria": [
                      {
                          "id": "test-value",
                          "name": "test-value",
                          "type": "prompt",
                          "conversation_goal_prompt": "test-value",
                          "use_knowledge_base": true,
                          "scope": "conversation",
                          "llm": "gpt-4o-mini",
                          "scoring_mode": "binary",
                          "max_score": 1,
                          "score_instructions": "test-value"
                      }
                  ]
              },
              "widget": {
                  "variant": "tiny",
                  "placement": "top-left",
                  "expandable": "never",
                  "feedback_mode": "none",
                  "bg_color": "test-value",
                  "text_color": "test-value",
                  "btn_color": "test-value",
                  "btn_text_color": "test-value",
                  "border_color": "test-value",
                  "focus_color": "test-value",
                  "border_radius": 1,
                  "btn_radius": 1,
                  "action_text": "test-value",
                  "start_call_text": "test-value",
                  "end_call_text": "test-value",
                  "expand_text": "test-value",
                  "listening_text": "test-value",
                  "speaking_text": "test-value",
                  "shareable_page_text": "test-value",
                  "shareable_page_show_terms": true,
                  "terms_text": "test-value",
                  "terms_html": "test-value",
                  "terms_key": "test-value",
                  "show_avatar_when_collapsed": true,
                  "disable_banner": true,
                  "override_link": "test-value",
                  "markdown_link_include_www": true,
                  "markdown_link_allow_http": true,
                  "mic_muting_enabled": true,
                  "transcript_enabled": true,
                  "text_input_enabled": true,
                  "conversation_mode_toggle_enabled": true,
                  "default_expanded": true,
                  "always_expanded": true,
                  "dismissible": true,
                  "start_collapsed": "never",
                  "show_agent_status": true,
                  "show_conversation_id": true,
                  "strip_audio_tags": true,
                  "syntax_highlight_theme": "light",
                  "show_resize_button": true,
                  "end_confirmation_enabled": true,
                  "mobile_fullscreen": true,
                  "transcript_speech_sync_enabled": true,
                  "layout": "default",
                  "language_selector": true,
                  "supports_text_only": true,
                  "custom_avatar_path": "test-value"
              },
              "data_collection": {
                  "key": {
                      "type": "boolean",
                      "description": "test-value",
                      "enum": [
                          "test-value"
                      ],
                      "is_system_provided": true,
                      "dynamic_variable": "test-value",
                      "allowed_values_dynamic_variable": "test-value",
                      "is_omitted": true,
                      "name": "test-value",
                      "llm": "gpt-4o-mini"
                  }
              },
              "data_collection_scopes": {
                  "key": "conversation"
              },
              "analysis_items": {
                  "evaluation_criteria": [
                      {
                          "source": "user",
                          "analysis_item_id": "test-value",
                          "version_id": "test-value",
                          "additional_version_ids": [
                              "test-value"
                          ],
                          "scope": "conversation",
                          "weight": 1
                      }
                  ]
              },
              "overrides": {
                  "custom_llm_extra_body": true,
                  "enable_conversation_initiation_client_data_from_webhook": true,
                  "enable_starting_workflow_node_id_from_client": true,
                  "enable_procedure_ids_from_client": true
              },
              "workspace_overrides": {
                  "conversation_initiation_client_data_webhook": {
                      "url": "test-value",
                      "request_headers": {
                          "key": "test-value"
                      }
                  }
              },
              "testing": {
                  "attached_tests": [
                      {
                          "test_id": "test-value",
                          "workflow_node_id": "test-value"
                      }
                  ]
              },
              "archived": true,
              "guardrails": {
                  "version": "1"
              },
              "summary_language": "test-value",
              "auto_translate_transcript_to_app_language": true,
              "auth": {
                  "enable_auth": true,
                  "require_origin_header": true,
                  "shareable_token": "test-value"
              },
              "call_limits": {
                  "agent_concurrency_limit": 1,
                  "daily_limit": 1,
                  "bursting_enabled": true
              },
              "queueing_config": {
                  "enabled": true,
                  "wait_timeout_seconds": 1800
              },
              "privacy": {
                  "record_voice": true,
                  "retention_days": 1,
                  "delete_transcript_and_pii": true,
                  "delete_audio": true,
                  "apply_to_existing_conversations": true,
                  "zero_retention_mode": true
              },
              "trust_context": "unknown",
              "analysis_llm": "gpt-4o-mini",
              "alerting": {
                  "auto_resolve_after_inactive_minutes": 1,
                  "environments": [
                      "test-value"
                  ]
              },
              "safety": {
                  "is_blocked_ivc": true,
                  "is_blocked_non_ivc": true,
                  "ignore_safety_evaluation": true
              }
          },
          "phone_numbers": [
              {
                  "phone_number": "test-value",
                  "label": "test-value",
                  "supports_inbound": true,
                  "supports_outbound": true,
                  "phone_number_id": "test-value",
                  "provider": "twilio"
              }
          ],
          "whatsapp_accounts": [
              {
                  "business_account_id": "test-value",
                  "phone_number_id": "test-value",
                  "business_account_name": "test-value",
                  "phone_number_name": "test-value",
                  "phone_number": "test-value",
                  "account_type": "cloud_api",
                  "assigned_agent_id": "test-value",
                  "enable_messaging": true,
                  "enable_audio_message_response": true,
                  "enable_typing_indicator": true,
                  "assigned_agent_name": "test-value",
                  "is_token_expired": true
              }
          ],
          "workflow": {
              "edges": {
                  "key": {
                      "source": "test-value",
                      "target": "test-value",
                      "forward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "backward_condition": {
                          "label": "test-value",
                          "type": "unconditional"
                      },
                      "reroutes": [
                          {
                              "x": 1,
                              "y": 1
                          }
                      ]
                  }
              },
              "nodes": {
                  "key": {
                      "type": "start",
                      "label": "test-value",
                      "position": {
                          "x": 1,
                          "y": 1
                      },
                      "edge_order": [
                          "test-value"
                      ]
                  }
              },
              "prevent_subagent_loops": true
          },
          "access_info": {
              "is_creator": true,
              "creator_name": "test-value",
              "creator_email": "test-value",
              "role": "admin",
              "anonymous_access_level_override": "admin",
              "access_source": "creator"
          },
          "tags": [
              "test-value"
          ],
          "version_id": "test-value",
          "branch_id": "test-value",
          "main_branch_id": "test-value",
          "procedures": {
              "key": {
                  "procedure_id": "test-value",
                  "version_id": "test-value",
                  "name": "test-value",
                  "type": "free_form",
                  "trigger": "test-value",
                  "referenced_tool_ids": [
                      "test-value"
                  ],
                  "referenced_kb_ids": [
                      "test-value"
                  ],
                  "referenced_procedure_ids": [
                      "test-value"
                  ],
                  "referenced_dynamic_variables": [
                      "test-value"
                  ],
                  "written_dynamic_variables": [
                      "test-value"
                  ],
                  "folder_parent_id": "test-value",
                  "visibility": {
                      "expression": {
                          "type": "string_literal",
                          "value": "test-value"
                      }
                  }
              }
          },
          "default_hold_audio_url": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $asrQuality = \ElevenLabs\Types\AsrQuality::High->value;

    $asrProvider = \ElevenLabs\Types\AsrProvider::Elevenlabs->value;

    $asrInputFormat = \ElevenLabs\Types\AsrInputFormat::Pcm8000->value;

    $asrConversationalConfig = new \ElevenLabs\Types\AsrConversationalConfig([
      'quality' => $asrQuality,
      'provider' => $asrProvider,
      'userInputAudioFormat' => $asrInputFormat,
      'keywords' => []
    ]);

    $turnEagerness = \ElevenLabs\Types\TurnEagerness::Patient->value;

    $spellingPatience = \ElevenLabs\Types\SpellingPatience::Auto->value;

    $turnModel = \ElevenLabs\Types\TurnModel::TurnV2->value;

    $softTimeoutConfig = new \ElevenLabs\Types\SoftTimeoutConfig([
      'timeoutSeconds' => -1,
      'message' => 'Hhmmmm...yeah.',
      'additionalSoftTimeoutMessages' => [],
      'useLlmGeneratedMessage' => true,
      'randomizeFillers' => true,
      'maxSoftTimeoutsPerGeneration' => 1,
      'pauseAfterFiller' => false,
      'llmGeneratedMessagePromptOverride' => 'llm_generated_message_prompt_override',
      'disableUntilFirstUserMessage' => true
    ]);

    $turnConfig = new \ElevenLabs\Types\TurnConfig([
      'turnTimeout' => 7,
      'initialWaitTime' => 0.06,
      'silenceEndCallTimeout' => -1,
      'turnEagerness' => $turnEagerness,
      'spellingPatience' => $spellingPatience,
      'speculativeTurn' => false,
      'retranscribeOnTurnTimeout' => false,
      'turnModel' => $turnModel,
      'interruptionIgnoreTerms' => [],
      'interruptionIgnoreTermLanguages' => [],
      'mergeWithDefaultIgnoreTerms' => false,
      'transcribeOnDisabledInterruptions' => false,
      'softTimeoutConfig' => $softTimeoutConfig,
      'noisyEnvironmentDetection' => true,
      'noisyEnvironmentMessage' =>
        'Sorry, I am hearing other people around you. Could you move to a quiet place?'
    ]);

    $ttsConversationalModel = \ElevenLabs\Types\TtsConversationalModel::ElevenTurboV2->value;

    $ttsModelFamily = \ElevenLabs\Types\TtsModelFamily::Turbo->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $supportedVoice = new \ElevenLabs\Types\SupportedVoice([
      'label' => 'label',
      'voiceId' => 'voice_id',
      'description' => 'description',
      'language' => 'language',
      'modelFamily' => $ttsModelFamily,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1.1,
      'similarityBoost' => 0.58,
      'cloneStrength' => 0.67,
      'gainDb' => -10.37
    ]);

    $suggestedAudioTag = new \ElevenLabs\Types\SuggestedAudioTag([
      'tag' => 'tag',
      'description' => 'description'
    ]);

    $ttsOutputFormat = \ElevenLabs\Types\TtsOutputFormat::Pcm8000->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $textNormalisationType = \ElevenLabs\Types\TextNormalisationType::SystemPrompt->value;

    $pydanticPronunciationDictionaryVersionLocator = new \ElevenLabs\Types\PydanticPronunciationDictionaryVersionLocator(
      [
        'pronunciationDictionaryId' => 'pronunciation_dictionary_id',
        'versionId' => 'version_id'
      ]
    );

    $effectsSpecOutput = new \ElevenLabs\Types\EffectsSpecOutput([
      'filterPresetId' => 'filter_preset_id',
      'distance' => 0.73,
      'environmentId' => 'environment_id',
      'backgroundNoiseId' => 'background_noise_id',
      'sendLevel' => 1,
      'pan' => 0.93
    ]);

    $ttsConversationalConfigOutput = new \ElevenLabs\Types\TtsConversationalConfigOutput([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'cjVigY5qzO86Huf0OWal',
      'supportedVoices' => [],
      'expressiveMode' => true,
      'suggestedAudioTags' => [],
      'agentOutputAudioFormat' => $ttsOutputFormat,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1,
      'similarityBoost' => 0.8,
      'cloneStrength' => 0.9,
      'gainDb' => 5.35,
      'textNormalisationType' => $textNormalisationType,
      'pronunciationDictionaryLocators' => [],
      'enablePhonemeTags' => true,
      'audioEffects' => $effectsSpecOutput
    ]);

    $clientEvent = \ElevenLabs\Types\ClientEvent::ConversationInitiationMetadata->value;

    $fileInputConfig = new \ElevenLabs\Types\FileInputConfig([
      'enabled' => true,
      'maxFilesInMemory' => 10,
      'maxFilesPerConversation' => 10
    ]);

    $dtmfInputConfig = new \ElevenLabs\Types\DtmfInputConfig([
      'dtmfInputTimeout' => 2,
      'hashTerminator' => true,
      'redactInput' => false
    ]);

    $backgroundSoundSourceType = \ElevenLabs\Types\BackgroundSoundSourceType::Preset->value;

    $backgroundSoundPresetId = \ElevenLabs\Types\BackgroundSoundPresetId::Office2->value;

    $backgroundSoundConfig = new \ElevenLabs\Types\BackgroundSoundConfig([
      'sourceType' => $backgroundSoundSourceType,
      'sourceId' => $backgroundSoundPresetId,
      'volume' => 0.15,
      'crossfadeLoop' => true
    ]);

    $conversationConfigOutput = new \ElevenLabs\Types\ConversationConfigOutput([
      'textOnly' => false,
      'maxDurationSeconds' => 600,
      'maxDurationWarningSeconds' => 9,
      'clientEvents' => [],
      'fileInput' => $fileInputConfig,
      'monitoringEnabled' => false,
      'monitoringEvents' => [],
      'dtmfInputSettings' => $dtmfInputConfig,
      'backgroundSound' => $backgroundSoundConfig,
      'sourceAttribution' => false
    ]);

    $asrConversationalConfigOverride = new \ElevenLabs\Types\AsrConversationalConfigOverride([
      'keywords' => []
    ]);

    $softTimeoutConfigOverride = new \ElevenLabs\Types\SoftTimeoutConfigOverride([
      'message' => 'message',
      'additionalSoftTimeoutMessages' => []
    ]);

    $turnConfigOverride = new \ElevenLabs\Types\TurnConfigOverride([
      'softTimeoutConfig' => $softTimeoutConfigOverride,
      'noisyEnvironmentMessage' => 'noisy_environment_message'
    ]);

    $ttsConversationalConfigOverride = new \ElevenLabs\Types\TtsConversationalConfigOverride([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'voice_id',
      'supportedVoices' => [],
      'stability' => 4.59,
      'speed' => 6.04,
      'similarityBoost' => 4.81,
      'cloneStrength' => 2.65,
      'gainDb' => 2.71,
      'pronunciationDictionaryLocators' => []
    ]);

    $conversationConfigOverride = new \ElevenLabs\Types\ConversationConfigOverride([
      'textOnly' => true,
      'maxDurationSeconds' => 7
    ]);

    $llm = \ElevenLabs\Types\Llm::Gpt4OMini->value;

    $llmReasoningEffort = \ElevenLabs\Types\LlmReasoningEffort::None->value;

    $knowledgeBaseDocumentType = \ElevenLabs\Types\KnowledgeBaseDocumentType::File->value;

    $documentUsageModeEnum = \ElevenLabs\Types\DocumentUsageModeEnum::Prompt->value;

    $knowledgeBaseLocator = new \ElevenLabs\Types\KnowledgeBaseLocator([
      'type' => $knowledgeBaseDocumentType,
      'name' => 'name',
      'id' => 'id',
      'usageMode' => $documentUsageModeEnum
    ]);

    $promptAgentApiModelOverrideOutput = new \ElevenLabs\Types\PromptAgentApiModelOverrideOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'toolIds' => [],
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => [],
      'knowledgeBase' => []
    ]);

    $agentConfigOverrideOutput = new \ElevenLabs\Types\AgentConfigOverrideOutput([
      'firstMessage' => 'first_message',
      'language' => 'language',
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'prompt' => $promptAgentApiModelOverrideOutput
    ]);

    $conversationConfigClientOverrideOutput = new \ElevenLabs\Types\ConversationConfigClientOverrideOutput(
      [
        'asr' => $asrConversationalConfigOverride,
        'turn' => $turnConfigOverride,
        'tts' => $ttsConversationalConfigOverride,
        'conversation' => $conversationConfigOverride,
        'agent' => $agentConfigOverrideOutput
      ]
    );

    $languagePresetTranslation = new \ElevenLabs\Types\LanguagePresetTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $languagePresetOutput = new \ElevenLabs\Types\LanguagePresetOutput([
      'overrides' => $conversationConfigClientOverrideOutput,
      'firstMessageTranslation' => $languagePresetTranslation,
      'softTimeoutTranslation' => $languagePresetTranslation,
      'noisyEnvironmentMessageTranslation' => $languagePresetTranslation
    ]);

    $vadConfig = new \ElevenLabs\Types\VadConfig();

    $verbosity = \ElevenLabs\Types\Verbosity::Auto->value;

    $outputFormat = \ElevenLabs\Types\OutputFormat::Mp32205032->value;

    $interactionBudget = \ElevenLabs\Types\InteractionBudget::Realtime->value;

    $behaviorOverride = new \ElevenLabs\Types\BehaviorOverride([
      'verbosity' => $verbosity,
      'outputFormat' => $outputFormat,
      'interactionBudget' => $interactionBudget
    ]);

    $subAgentOutputExecutionMode = \ElevenLabs\Types\SubAgentOutputExecutionMode::Immediate->value;

    $objectJsonSchemaPropertyOutputType =
      \ElevenLabs\Types\ObjectJsonSchemaPropertyOutputType::Object->value;

    $literalJsonSchemaPropertyType = \ElevenLabs\Types\Type12::Boolean->value;

    $allowedValues = new \ElevenLabs\Types\AllowedValues([
      'dynamicVariable' => 'dynamic_variable',
      'skipIfMissing' => false
    ]);

    $literalJsonSchemaPropertyConstantValue = 'reprehenderit';

    $objectJsonSchemaPropertyOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $requiredConstraint = new \ElevenLabs\Types\RequiredConstraint([
      'required' => []
    ]);

    $requiredConstraints = new \ElevenLabs\Types\RequiredConstraints([
      'anyOf' => [],
      'allOf' => []
    ]);

    $objectJsonSchemaPropertyOutputAdditionalProperties = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $objectJsonSchemaPropertyOutput = new \ElevenLabs\Types\ObjectJsonSchemaPropertyOutput([
      'description' => 'description',
      'dynamicVariable' => 'dynamic_variable',
      'constantValue' => [],
      'isOmitted' => true,
      'type' => $objectJsonSchemaPropertyOutputType,
      'required' => [],
      'properties' => [],
      'requiredConstraints' => $requiredConstraints,
      'additionalProperties' => $objectJsonSchemaPropertyOutputAdditionalProperties
    ]);

    $subAgentOutput = new \ElevenLabs\Types\SubAgentOutput([
      'executionMode' => $subAgentOutputExecutionMode,
      'timeoutSecs' => 60,
      'agentId' => 'agent_id',
      'branchId' => 'branch_id',
      'description' => 'description',
      'parameters' => $objectJsonSchemaPropertyOutput
    ]);

    $selfSubagentExecutionMode = \ElevenLabs\Types\SelfSubagentExecutionMode::Immediate->value;

    $selfSubagent = new \ElevenLabs\Types\SelfSubagent([
      'executionMode' => $selfSubagentExecutionMode,
      'timeoutSecs' => 60,
      'description' => 'description'
    ]);

    $subagentConfigOutputPreToolSpeech =
      \ElevenLabs\Types\SubagentConfigOutputPreToolSpeech::Force->value;

    $subagentConfigOutput = new \ElevenLabs\Types\SubagentConfigOutput([
      'agents' => [],
      'selfSubagent' => $selfSubagent,
      'preToolSpeech' => $subagentConfigOutputPreToolSpeech
    ]);

    $llmServiceTier = \ElevenLabs\Types\LlmServiceTier::Standard->value;

    $systemToolConfigOutputType = \ElevenLabs\Types\SystemToolConfigOutputType::System->value;

    $toolInterruptionMode = \ElevenLabs\Types\ToolInterruptionMode::Allow->value;

    $preToolSpeechMode = \ElevenLabs\Types\PreToolSpeechMode::Auto->value;

    $dynamicVariableAssignmentSource =
      \ElevenLabs\Types\DynamicVariableAssignmentSource::Response->value;

    $dynamicVariableAssignment = new \ElevenLabs\Types\DynamicVariableAssignment([
      'source' => $dynamicVariableAssignmentSource,
      'dynamicVariable' => 'dynamic_variable',
      'valuePath' => 'value_path',
      'sanitize' => true,
      'preserveNativeType' => false
    ]);

    $toolCallSoundType = \ElevenLabs\Types\ToolCallSoundType::Typing->value;

    $toolCallSoundBehavior = \ElevenLabs\Types\ToolCallSoundBehavior::Auto->value;

    $toolErrorHandlingMode = \ElevenLabs\Types\ToolErrorHandlingMode::Auto->value;

    $largeResultHandling = new \ElevenLabs\Types\LargeResultHandling([
      'enabled' => false,
      'maxTextResultLength' => 244537,
      'maxVoiceResultLength' => 244626
    ]);

    $endCallToolConfigSystemToolType =
      \ElevenLabs\Types\EndCallToolConfigSystemToolType::EndCall->value;

    $endCallToolConfig = new \ElevenLabs\Types\EndCallToolConfig([
      'systemToolType' => $endCallToolConfigSystemToolType
    ]);
    $systemToolConfigOutputParams = \ElevenLabs\Types\SystemToolConfigOutputParams::endCall(
      $endCallToolConfig
    );

    $systemToolConfigOutput = new \ElevenLabs\Types\SystemToolConfigOutput([
      'type' => $systemToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => true,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'params' => $systemToolConfigOutputParams
    ]);

    $builtInToolsOutput = new \ElevenLabs\Types\BuiltInToolsOutput([
      'transferToAgent' => $systemToolConfigOutput,
      'updateState' => $systemToolConfigOutput,
      'endCall' => $systemToolConfigOutput,
      'languageDetection' => $systemToolConfigOutput,
      'transferToNumber' => $systemToolConfigOutput,
      'skipTurn' => $systemToolConfigOutput,
      'playKeypadTouchTone' => $systemToolConfigOutput,
      'voicemailDetection' => $systemToolConfigOutput
    ]);

    $customLlmApiKey = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmMtlsAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmapiType = \ElevenLabs\Types\CustomLlmapiType::ChatCompletions->value;

    $customLlm = new \ElevenLabs\Types\CustomLlm([
      'url' => 'url',
      'modelId' => 'model_id',
      'apiKey' => $customLlmApiKey,
      'authConnection' => $customLlmAuthConnection,
      'mtlsAuthConnection' => $customLlmMtlsAuthConnection,
      'requestHeaders' => [],
      'apiVersion' => 'api_version',
      'apiType' => $customLlmapiType
    ]);

    $embeddingModelEnum = \ElevenLabs\Types\EmbeddingModelEnum::E5Mistral7BInstruct->value;

    $searchStrategy = \ElevenLabs\Types\SearchStrategy::Cat->value;

    $knowledgeBaseToolInfo = new \ElevenLabs\Types\KnowledgeBaseToolInfo([
      'enabledStrategies' => []
    ]);

    $ragConfigOutput = new \ElevenLabs\Types\RagConfigOutput([
      'enabled' => true,
      'embeddingModel' => $embeddingModelEnum,
      'maxVectorDistance' => 0.5,
      'maxDocumentsLength' => 50000,
      'maxRetrievedRagChunksCount' => 5,
      'numCandidates' => 4886,
      'queryRewritePromptOverride' => 'query_rewrite_prompt_override',
      'knowledgeBaseToolInfo' => $knowledgeBaseToolInfo,
      'includeSourceUrls' => true
    ]);

    $backupLlmDefaultPreference = \ElevenLabs\Types\BackupLlmDefaultPreference::Default_->value;

    $backupLlmDefault = new \ElevenLabs\Types\BackupLlmDefault([
      'preference' => $backupLlmDefaultPreference
    ]);
    $promptAgentApiModelOutputBackupLlmConfig = \ElevenLabs\Types\PromptAgentApiModelOutputBackupLlmConfig::default(
      $backupLlmDefault
    );

    $webhookToolConfigOutputType = \ElevenLabs\Types\WebhookToolConfigOutputType::Webhook->value;

    $dynamicVariablesConfig = new \ElevenLabs\Types\DynamicVariablesConfig([
      'dynamicVariablePlaceholders' => []
    ]);

    $toolExecutionMode = \ElevenLabs\Types\ToolExecutionMode::Immediate->value;

    $webhookToolApiSchemaConfigOutputRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $webhookToolApiSchemaConfigOutputMethod =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputMethod::Get->value;

    $literalJsonSchemaProperty = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutput = new \ElevenLabs\Types\QueryParamsJsonSchemaOutput([
      'properties' => [],
      'required' => []
    ]);

    $responseFilterMode = \ElevenLabs\Types\ResponseFilterMode::All->value;

    $responseFilterContentType =
      \ElevenLabs\Types\ResponseFilterContentType::ApplicationJson->value;

    $responseFilter = new \ElevenLabs\Types\ResponseFilter([
      'mode' => $responseFilterMode,
      'filters' => [],
      'contentType' => $responseFilterContentType
    ]);

    $webhookToolApiSchemaConfigOutputContentType =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputContentType::ApplicationJson->value;

    $webhookToolApiSchemaConfigOutputAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $webhookToolApiSchemaConfigOutput = new \ElevenLabs\Types\WebhookToolApiSchemaConfigOutput([
      'requestHeaders' => [],
      'url' => 'url',
      'method' => $webhookToolApiSchemaConfigOutputMethod,
      'pathParamsSchema' => [],
      'queryParamsSchema' => $queryParamsJsonSchemaOutput,
      'requestBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseFilter' => $responseFilter,
      'contentType' => $webhookToolApiSchemaConfigOutputContentType,
      'authResolvedParams' => [],
      'authConnection' => $webhookToolApiSchemaConfigOutputAuthConnection
    ]);

    $webhookToolConfigOutput = new \ElevenLabs\Types\WebhookToolConfigOutput([
      'type' => $webhookToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => false,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'dynamicVariables' => $dynamicVariablesConfig,
      'executionMode' => $toolExecutionMode,
      'apiSchema' => $webhookToolApiSchemaConfigOutput,
      'followRedirects' => false,
      'followRedirectsAllowedDomains' => []
    ]);
    $promptAgentApiModelOutputToolsItem = \ElevenLabs\Types\PromptAgentApiModelOutputToolsItem::webhook(
      $webhookToolConfigOutput
    );

    $promptAgentApiModelOutput = new \ElevenLabs\Types\PromptAgentApiModelOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'serviceTier' => $llmServiceTier,
      'thinkingBudget' => 7,
      'enableReasoningSummary' => true,
      'temperature' => 4.87,
      'maxTokens' => -1,
      'toolIds' => [],
      'toolIdsStrict' => true,
      'builtInTools' => $builtInToolsOutput,
      'enableParallelToolCalls' => true,
      'mcpServerIds' => [],
      'nativeMcpServerIds' => [],
      'knowledgeBase' => [],
      'customLlm' => $customLlm,
      'ignoreDefaultPersonality' => true,
      'rag' => $ragConfigOutput,
      'timezone' => 'timezone',
      'backupLlmConfig' => $promptAgentApiModelOutputBackupLlmConfig,
      'cascadeTimeoutSeconds' => 4,
      'tools' => []
    ]);

    $agentConfig = new \ElevenLabs\Types\AgentConfig([
      'firstMessage' => 'first_message',
      'language' => 'en',
      'hinglishMode' => true,
      'dynamicVariables' => [],
      'disableFirstMessageInterruptions' => false,
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'textBehaviorOverrides' => [],
      'subagentConfig' => $subagentConfigOutput,
      'prompt' => $promptAgentApiModelOutput
    ]);

    $conversationalConfig = new \ElevenLabs\Types\ConversationalConfig([
      'asr' => $asrConversationalConfig,
      'turn' => $turnConfig,
      'tts' => $ttsConversationalConfigOutput,
      'conversation' => $conversationConfigOutput,
      'languagePresets' => [],
      'vad' => $vadConfig,
      'agent' => $agentConfig
    ]);

    $promptEvaluationCriteriaType = \ElevenLabs\Types\PromptEvaluationCriteriaType::Prompt->value;

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $criteriaScoringMode = \ElevenLabs\Types\CriteriaScoringMode::Binary->value;

    $promptEvaluationCriteria = new \ElevenLabs\Types\PromptEvaluationCriteria([
      'id' => 'id',
      'name' => 'name',
      'type' => $promptEvaluationCriteriaType,
      'conversationGoalPrompt' => 'conversation_goal_prompt',
      'useKnowledgeBase' => false,
      'scope' => $analysisScope,
      'llm' => $llm,
      'scoringMode' => $criteriaScoringMode,
      'maxScore' => 100,
      'scoreInstructions' => 'score_instructions'
    ]);

    $evaluationSettingsInput = new \ElevenLabs\Types\EvaluationSettingsInput([
      'criteria' => []
    ]);

    $embedVariant = \ElevenLabs\Types\EmbedVariant::Tiny->value;

    $widgetPlacement = \ElevenLabs\Types\WidgetPlacement::TopLeft->value;

    $widgetExpandable = \ElevenLabs\Types\WidgetExpandable::Never->value;

    $orbAvatarType = \ElevenLabs\Types\OrbAvatarType::Orb->value;

    $orbAvatar = new \ElevenLabs\Types\OrbAvatar([
      'type' => $orbAvatarType,
      'color1' => '#2792dc',
      'color2' => '#9ce6e6'
    ]);
    $widgetConfigAvatar = \ElevenLabs\Types\WidgetConfigAvatar::orb($orbAvatar);

    $widgetFeedbackMode = \ElevenLabs\Types\WidgetFeedbackMode::None->value;

    $widgetEndFeedbackType = \ElevenLabs\Types\WidgetEndFeedbackType::Rating->value;

    $widgetEndFeedbackConfig = new \ElevenLabs\Types\WidgetEndFeedbackConfig([
      'type' => $widgetEndFeedbackType
    ]);

    $allowlistItem = new \ElevenLabs\Types\AllowlistItem([
      'hostname' => 'hostname'
    ]);

    $widgetStartCollapsed = \ElevenLabs\Types\WidgetStartCollapsed::Never->value;

    $widgetConfigSyntaxHighlightTheme =
      \ElevenLabs\Types\WidgetConfigSyntaxHighlightTheme::Light->value;

    $widgetTextContents = new \ElevenLabs\Types\WidgetTextContents([
      'mainLabel' => 'main_label',
      'startCall' => 'start_call',
      'startChat' => 'start_chat',
      'newCall' => 'new_call',
      'resumeCall' => 'resume_call',
      'endCall' => 'end_call',
      'endChat' => 'end_chat',
      'muteMicrophone' => 'mute_microphone',
      'changeLanguage' => 'change_language',
      'collapse' => 'collapse',
      'expand' => 'expand',
      'expandWidget' => 'expand_widget',
      'collapseWidget' => 'collapse_widget',
      'dismiss' => 'dismiss',
      'openChat' => 'open_chat',
      'copied' => 'copied',
      'acceptTerms' => 'accept_terms',
      'dismissTerms' => 'dismiss_terms',
      'endChatConfirmationTitle' => 'end_chat_confirmation_title',
      'endChatConfirmationDescription' => 'end_chat_confirmation_description',
      'endCallConfirmationTitle' => 'end_call_confirmation_title',
      'endCallConfirmationDescription' => 'end_call_confirmation_description',
      'endCallConfirm' => 'end_call_confirm',
      'cancelEndConfirmation' => 'cancel_end_confirmation',
      'listeningStatus' => 'listening_status',
      'speakingStatus' => 'speaking_status',
      'connectingStatus' => 'connecting_status',
      'reconnectingStatus' => 'reconnecting_status',
      'chattingStatus' => 'chatting_status',
      'queueWaitingStatus' => 'queue_waiting_status',
      'queueWaitingStatusShort' => 'queue_waiting_status_short',
      'inputLabel' => 'input_label',
      'inputPlaceholder' => 'input_placeholder',
      'inputPlaceholderTextOnly' => 'input_placeholder_text_only',
      'inputPlaceholderNewConversation' => 'input_placeholder_new_conversation',
      'userEndedConversation' => 'user_ended_conversation',
      'agentEndedConversation' => 'agent_ended_conversation',
      'conversationId' => 'conversation_id',
      'errorOccurred' => 'error_occurred',
      'queueTimedOut' => 'queue_timed_out',
      'copyId' => 'copy_id',
      'initiateFeedback' => 'initiate_feedback',
      'requestFollowUpFeedback' => 'request_follow_up_feedback',
      'thanksForFeedback' => 'thanks_for_feedback',
      'thanksForFeedbackDetails' => 'thanks_for_feedback_details',
      'followUpFeedbackPlaceholder' => 'follow_up_feedback_placeholder',
      'submit' => 'submit',
      'goBack' => 'go_back',
      'sendMessage' => 'send_message',
      'textMode' => 'text_mode',
      'voiceMode' => 'voice_mode',
      'voiceModeLabel' => 'voice_mode_label',
      'textModeLabel' => 'text_mode_label',
      'switchedToTextMode' => 'switched_to_text_mode',
      'switchedToVoiceMode' => 'switched_to_voice_mode',
      'copy' => 'copy',
      'download' => 'download',
      'wrap' => 'wrap',
      'agentWorking' => 'agent_working',
      'agentDone' => 'agent_done',
      'agentError' => 'agent_error',
      'attachFile' => 'attach_file',
      'removeFile' => 'remove_file',
      'fileUploadError' => 'file_upload_error',
      'fileTypeUnsupported' => 'file_type_unsupported',
      'fileTooLarge' => 'file_too_large',
      'fileLimitReached' => 'file_limit_reached',
      'typingIndicator' => 'typing_indicator',
      'thinkingStatus' => 'thinking_status',
      'richContentUnavailable' => 'rich_content_unavailable',
      'carouselPrevious' => 'carousel_previous',
      'carouselNext' => 'carousel_next',
      'newMessage' => 'new_message',
      'newMessages' => 'new_messages'
    ]);

    $widgetStyles = new \ElevenLabs\Types\WidgetStyles([
      'base' => 'base',
      'baseHover' => 'base_hover',
      'baseActive' => 'base_active',
      'baseBorder' => 'base_border',
      'baseSubtle' => 'base_subtle',
      'basePrimary' => 'base_primary',
      'baseError' => 'base_error',
      'accent' => 'accent',
      'accentHover' => 'accent_hover',
      'accentActive' => 'accent_active',
      'accentBorder' => 'accent_border',
      'accentSubtle' => 'accent_subtle',
      'accentPrimary' => 'accent_primary',
      'launcherBase' => 'launcher_base',
      'launcherBaseHover' => 'launcher_base_hover',
      'launcherBaseActive' => 'launcher_base_active',
      'launcherBaseBorder' => 'launcher_base_border',
      'launcherBaseSubtle' => 'launcher_base_subtle',
      'launcherBasePrimary' => 'launcher_base_primary',
      'launcherAccent' => 'launcher_accent',
      'launcherAccentHover' => 'launcher_accent_hover',
      'launcherAccentActive' => 'launcher_accent_active',
      'launcherAccentPrimary' => 'launcher_accent_primary',
      'overlayPadding' => 6.93,
      'buttonRadius' => 4.17,
      'inputRadius' => 7.38,
      'bubbleRadius' => 0.95,
      'sheetRadius' => 6.61,
      'compactSheetRadius' => 1.41,
      'dropdownSheetRadius' => 3.51
    ]);

    $widgetLayout = \ElevenLabs\Types\WidgetLayout::Default_->value;

    $widgetTextContentsTranslation = new \ElevenLabs\Types\WidgetTextContentsTranslation([
      'source' => [],
      'text' => []
    ]);

    $widgetTermsTranslation = new \ElevenLabs\Types\WidgetTermsTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $widgetLanguagePreset = new \ElevenLabs\Types\WidgetLanguagePreset([
      'textContents' => $widgetTextContents,
      'textContentsTranslation' => $widgetTextContentsTranslation,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'termsTranslation' => $widgetTermsTranslation
    ]);

    $widgetConfig = new \ElevenLabs\Types\WidgetConfig([
      'variant' => $embedVariant,
      'placement' => $widgetPlacement,
      'expandable' => $widgetExpandable,
      'avatar' => $widgetConfigAvatar,
      'feedbackMode' => $widgetFeedbackMode,
      'endFeedback' => $widgetEndFeedbackConfig,
      'bgColor' => '#ffffff',
      'textColor' => '#000000',
      'btnColor' => '#000000',
      'btnTextColor' => '#ffffff',
      'borderColor' => '#e1e1e1',
      'focusColor' => '#000000',
      'borderRadius' => 3,
      'btnRadius' => 3,
      'actionText' => 'action_text',
      'startCallText' => 'start_call_text',
      'endCallText' => 'end_call_text',
      'expandText' => 'expand_text',
      'listeningText' => 'listening_text',
      'speakingText' => 'speaking_text',
      'shareablePageText' => 'shareable_page_text',
      'shareablePageShowTerms' => true,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'showAvatarWhenCollapsed' => true,
      'disableBanner' => false,
      'overrideLink' => 'override_link',
      'markdownLinkAllowedHosts' => [],
      'markdownLinkIncludeWww' => true,
      'markdownLinkAllowHttp' => true,
      'micMutingEnabled' => true,
      'transcriptEnabled' => true,
      'textInputEnabled' => true,
      'conversationModeToggleEnabled' => false,
      'defaultExpanded' => true,
      'alwaysExpanded' => true,
      'dismissible' => true,
      'startCollapsed' => $widgetStartCollapsed,
      'showAgentStatus' => true,
      'showConversationId' => true,
      'stripAudioTags' => true,
      'syntaxHighlightTheme' => $widgetConfigSyntaxHighlightTheme,
      'textContents' => $widgetTextContents,
      'styles' => $widgetStyles,
      'showResizeButton' => true,
      'endConfirmationEnabled' => true,
      'mobileFullscreen' => true,
      'transcriptSpeechSyncEnabled' => true,
      'layout' => $widgetLayout,
      'languageSelector' => true,
      'supportsTextOnly' => true,
      'customAvatarPath' => 'custom_avatar_path',
      'languagePresets' => []
    ]);

    $analysisPropertyType = \ElevenLabs\Types\AnalysisPropertyType::Boolean->value;

    $analysisPropertyConstantValue = 'cillum proiden';

    $analysisProperty = new \ElevenLabs\Types\AnalysisProperty([
      'type' => $analysisPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => false,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $analysisPropertyConstantValue,
      'isOmitted' => true,
      'name' => 'name',
      'llm' => $llm
    ]);

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $attachedUserEvaluationRefSource =
      \ElevenLabs\Types\AttachedUserEvaluationRefSource::User->value;

    $attachedUserEvaluationRef = new \ElevenLabs\Types\AttachedUserEvaluationRef([
      'source' => $attachedUserEvaluationRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'additionalVersionIds' => [],
      'scope' => $analysisScope,
      'weight' => 1.74
    ]);
    $agentAnalysisItemsInputEvaluationCriteriaItem = \ElevenLabs\Types\AgentAnalysisItemsInputEvaluationCriteriaItem::user(
      $attachedUserEvaluationRef
    );

    $attachedUserDataCollectionRefSource =
      \ElevenLabs\Types\AttachedUserDataCollectionRefSource::User->value;

    $attachedUserDataCollectionRef = new \ElevenLabs\Types\AttachedUserDataCollectionRef([
      'source' => $attachedUserDataCollectionRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'scope' => $analysisScope
    ]);
    $agentAnalysisItemsInputDataCollectionItem = \ElevenLabs\Types\AgentAnalysisItemsInputDataCollectionItem::user(
      $attachedUserDataCollectionRef
    );

    $agentAnalysisItemsInput = new \ElevenLabs\Types\AgentAnalysisItemsInput([
      'evaluationCriteria' => [],
      'dataCollection' => []
    ]);

    $asrConversationalConfigOverrideConfig = new \ElevenLabs\Types\AsrConversationalConfigOverrideConfig(
      [
        'keywords' => false
      ]
    );

    $softTimeoutConfigOverrideConfig = new \ElevenLabs\Types\SoftTimeoutConfigOverrideConfig([
      'message' => true,
      'additionalSoftTimeoutMessages' => true
    ]);

    $turnConfigOverrideConfig = new \ElevenLabs\Types\TurnConfigOverrideConfig([
      'softTimeoutConfig' => $softTimeoutConfigOverrideConfig,
      'noisyEnvironmentMessage' => true
    ]);

    $ttsConversationalConfigOverrideConfig = new \ElevenLabs\Types\TtsConversationalConfigOverrideConfig(
      [
        'modelId' => true,
        'voiceId' => false,
        'supportedVoices' => false,
        'stability' => true,
        'speed' => true,
        'similarityBoost' => true,
        'cloneStrength' => true,
        'gainDb' => true,
        'pronunciationDictionaryLocators' => false
      ]
    );

    $conversationConfigOverrideConfig = new \ElevenLabs\Types\ConversationConfigOverrideConfig([
      'textOnly' => true,
      'maxDurationSeconds' => false
    ]);

    $promptAgentApiModelOverrideConfig = new \ElevenLabs\Types\PromptAgentApiModelOverrideConfig([
      'prompt' => true,
      'llm' => false,
      'reasoningEffort' => false,
      'toolIds' => false,
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => true,
      'knowledgeBase' => false
    ]);

    $agentConfigOverrideConfig = new \ElevenLabs\Types\AgentConfigOverrideConfig([
      'firstMessage' => true,
      'language' => false,
      'maxConversationDurationMessage' => true,
      'prompt' => $promptAgentApiModelOverrideConfig
    ]);

    $conversationConfigClientOverrideConfigInput = new \ElevenLabs\Types\ConversationConfigClientOverrideConfigInput(
      [
        'asr' => $asrConversationalConfigOverrideConfig,
        'turn' => $turnConfigOverrideConfig,
        'tts' => $ttsConversationalConfigOverrideConfig,
        'conversation' => $conversationConfigOverrideConfig,
        'agent' => $agentConfigOverrideConfig
      ]
    );

    $conversationInitiationClientDataConfigInput = new \ElevenLabs\Types\ConversationInitiationClientDataConfigInput(
      [
        'conversationConfigOverride' => $conversationConfigClientOverrideConfigInput,
        'customLlmExtraBody' => false,
        'enableConversationInitiationClientDataFromWebhook' => true,
        'enableStartingWorkflowNodeIdFromClient' => false,
        'enableProcedureIdsFromClient' => false
      ]
    );

    $conversationInitiationClientDataWebhookRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $conversationInitiationClientDataWebhook = new \ElevenLabs\Types\ConversationInitiationClientDataWebhook(
      [
        'url' => 'url',
        'requestHeaders' => []
      ]
    );

    $webhookEventType = \ElevenLabs\Types\WebhookEventType::Transcript->value;

    $webhookTranscriptFormat = \ElevenLabs\Types\WebhookTranscriptFormat::Json->value;

    $convAiWebhooks = new \ElevenLabs\Types\ConvAiWebhooks([
      'postCallWebhookId' => 'post_call_webhook_id',
      'events' => [],
      'transcriptFormat' => $webhookTranscriptFormat,
      'includeEnvelope' => true,
      'excludeTranscript' => false,
      'litePayload' => false,
      'audioAsUrl' => true,
      'sendAudio' => true
    ]);

    $agentWorkspaceOverridesInput = new \ElevenLabs\Types\AgentWorkspaceOverridesInput([
      'conversationInitiationClientDataWebhook' => $conversationInitiationClientDataWebhook,
      'webhooks' => $convAiWebhooks
    ]);

    $attachedTestModel = new \ElevenLabs\Types\AttachedTestModel([
      'testId' => 'test_id',
      'workflowNodeId' => 'workflow_node_id'
    ]);

    $agentTestingSettings = new \ElevenLabs\Types\AgentTestingSettings([
      'attachedTests' => []
    ]);

    $guardrailsV1InputVersion = \ElevenLabs\Types\GuardrailsV1InputVersion::One->value;

    $focusGuardrail = new \ElevenLabs\Types\FocusGuardrail([
      'isEnabled' => true
    ]);

    $promptInjectionGuardrail = new \ElevenLabs\Types\PromptInjectionGuardrail([
      'isEnabled' => true
    ]);

    $syntheticVoiceGuardrail = new \ElevenLabs\Types\SyntheticVoiceGuardrail([
      'isEnabled' => true
    ]);

    $humanVoiceGuardrail = new \ElevenLabs\Types\HumanVoiceGuardrail([
      'isEnabled' => true
    ]);

    $guardrailExecutionMode = \ElevenLabs\Types\GuardrailExecutionMode::Streaming->value;

    $contentThresholdGuardrailThreshold = \ElevenLabs\Types\Threshold2::Low->value;

    $contentThresholdGuardrail = new \ElevenLabs\Types\ContentThresholdGuardrail([
      'isEnabled' => true,
      'threshold' => $contentThresholdGuardrailThreshold
    ]);

    $contentConfig = new \ElevenLabs\Types\ContentConfig([
      'sexual' => $contentThresholdGuardrail,
      'violence' => $contentThresholdGuardrail,
      'harassment' => $contentThresholdGuardrail,
      'selfHarm' => $contentThresholdGuardrail,
      'profanity' => $contentThresholdGuardrail,
      'religionOrPolitics' => $contentThresholdGuardrail,
      'medicalAndLegalInformation' => $contentThresholdGuardrail
    ]);

    $endCallTriggerActionType = \ElevenLabs\Types\EndCallTriggerActionType::EndCall->value;

    $endCallTriggerAction = new \ElevenLabs\Types\EndCallTriggerAction([
      'type' => $endCallTriggerActionType
    ]);
    $contentGuardrailInputTriggerAction = \ElevenLabs\Types\ContentGuardrailInputTriggerAction::endCall(
      $endCallTriggerAction
    );

    $contentGuardrailInput = new \ElevenLabs\Types\ContentGuardrailInput([
      'executionMode' => $guardrailExecutionMode,
      'config' => $contentConfig,
      'triggerAction' => $contentGuardrailInputTriggerAction
    ]);

    $customGuardrailConfigModel =
      \ElevenLabs\Types\CustomGuardrailConfigModel::Gemini25FlashLite->value;

    $customGuardrailConfigTriggerAction = \ElevenLabs\Types\CustomGuardrailConfigTriggerAction::endCall(
      $endCallTriggerAction
    );

    $customGuardrailConfig = new \ElevenLabs\Types\CustomGuardrailConfig([
      'isEnabled' => false,
      'name' => 'name',
      'prompt' => 'prompt',
      'executionMode' => $guardrailExecutionMode,
      'model' => $customGuardrailConfigModel,
      'serviceTier' => $llmServiceTier,
      'historyMessageCount' => 18,
      'triggerAction' => $customGuardrailConfigTriggerAction,
      'includeRationale' => true,
      'evaluateFullResponseOnly' => false
    ]);

    $customGuardrailsConfigInput = new \ElevenLabs\Types\CustomGuardrailsConfigInput([
      'configs' => []
    ]);

    $customGuardrailInput = new \ElevenLabs\Types\CustomGuardrailInput([
      'config' => $customGuardrailsConfigInput
    ]);

    $guardrailsV1Input = new \ElevenLabs\Types\GuardrailsV1Input([
      'version' => $guardrailsV1InputVersion,
      'focus' => $focusGuardrail,
      'promptInjection' => $promptInjectionGuardrail,
      'syntheticVoice' => $syntheticVoiceGuardrail,
      'humanVoice' => $humanVoiceGuardrail,
      'content' => $contentGuardrailInput,
      'custom' => $customGuardrailInput
    ]);

    $authSettings = new \ElevenLabs\Types\AuthSettings([
      'enableAuth' => true,
      'allowlist' => [],
      'requireOriginHeader' => false,
      'shareableToken' => 'shareable_token'
    ]);

    $agentCallLimits = new \ElevenLabs\Types\AgentCallLimits([
      'agentConcurrencyLimit' => -1,
      'dailyLimit' => 100000,
      'burstingEnabled' => true
    ]);

    $agentHoldAudioConfig = new \ElevenLabs\Types\AgentHoldAudioConfig([
      'audioPath' => 'audio_path',
      'audioUrl' => 'audio_url',
      'originalFilename' => 'original_filename',
      'durationSecs' => 4.12,
      'sizeBytes' => 4
    ]);

    $agentQueueingConfig = new \ElevenLabs\Types\AgentQueueingConfig([
      'enabled' => true,
      'waitTimeoutSeconds' => 180,
      'holdAudio' => $agentHoldAudioConfig
    ]);

    $configEntityType = \ElevenLabs\Types\ConfigEntityType::Name->value;

    $conversationHistoryRedactionConfig = new \ElevenLabs\Types\ConversationHistoryRedactionConfig([
      'enabled' => false,
      'entities' => [],
      'excludedDataCollectionIds' => []
    ]);

    $userMemoryScale = \ElevenLabs\Types\UserMemoryScale::Minimal->value;

    $identityVerificationMethod = \ElevenLabs\Types\IdentityVerificationMethod::Unverified->value;

    $identityPolicyRule = new \ElevenLabs\Types\IdentityPolicyRule([
      'verificationMethod' => $identityVerificationMethod
    ]);

    $identityPolicyInput = new \ElevenLabs\Types\IdentityPolicyInput([
      'rules' => [$identityPolicyRule]
    ]);

    $userMemorySettingsInput = new \ElevenLabs\Types\UserMemorySettingsInput([
      'enabled' => false,
      'scale' => $userMemoryScale,
      'identityPolicy' => $identityPolicyInput
    ]);

    $privacyConfigInput = new \ElevenLabs\Types\PrivacyConfigInput([
      'recordVoice' => true,
      'retentionDays' => -1,
      'deleteTranscriptAndPii' => true,
      'deleteAudio' => false,
      'applyToExistingConversations' => true,
      'zeroRetentionMode' => true,
      'conversationHistoryRedaction' => $conversationHistoryRedactionConfig,
      'userMemory' => $userMemorySettingsInput
    ]);

    $agentTrustContext = \ElevenLabs\Types\AgentTrustContext::Unknown->value;

    $topicDiscoverySettings = new \ElevenLabs\Types\TopicDiscoverySettings();

    $sentimentAnalysisSettings = new \ElevenLabs\Types\SentimentAnalysisSettings();

    $alertingMonitorConfig = new \ElevenLabs\Types\AlertingMonitorConfig([
      'enabled' => false,
      'threshold' => 0.02,
      'relativeIncreaseThreshold' => 5.95,
      'minFailureCount' => 5,
      'minHistoryBucketCount' => 4,
      'minSampleCount' => 10,
      'suspectTriggerThreshold' => 8,
      'autoResolveAfterInactiveMinutes' => 10
    ]);

    $alertingWebhookNotifierType = \ElevenLabs\Types\AlertingWebhookNotifierType::Webhook->value;

    $alertingWebhookNotifier = new \ElevenLabs\Types\AlertingWebhookNotifier([
      'type' => $alertingWebhookNotifierType,
      'webhookId' => 'webhook_id'
    ]);
    $alertingSettingsNotifiersItem = \ElevenLabs\Types\AlertingSettingsNotifiersItem::webhook(
      $alertingWebhookNotifier
    );

    $alertingSettings = new \ElevenLabs\Types\AlertingSettings([
      'monitorConfigs' => [],
      'autoResolveAfterInactiveMinutes' => 5,
      'environments' => ['environments'],
      'notifiers' => []
    ]);

    $agentPlatformSettingsRequestModel = new \ElevenLabs\Types\AgentPlatformSettingsRequestModel([
      'evaluation' => $evaluationSettingsInput,
      'widget' => $widgetConfig,
      'dataCollection' => [],
      'dataCollectionScopes' => [],
      'analysisItems' => $agentAnalysisItemsInput,
      'overrides' => $conversationInitiationClientDataConfigInput,
      'workspaceOverrides' => $agentWorkspaceOverridesInput,
      'testing' => $agentTestingSettings,
      'archived' => true,
      'guardrails' => $guardrailsV1Input,
      'summaryLanguage' => 'summary_language',
      'autoTranslateTranscriptToAppLanguage' => false,
      'auth' => $authSettings,
      'callLimits' => $agentCallLimits,
      'queueingConfig' => $agentQueueingConfig,
      'privacy' => $privacyConfigInput,
      'trustContext' => $agentTrustContext,
      'analysisLlm' => $llm,
      'topicDiscovery' => $topicDiscoverySettings,
      'sentimentAnalysis' => $sentimentAnalysisSettings,
      'alerting' => $alertingSettings
    ]);

    $workflowUnconditionalModelInputType =
      \ElevenLabs\Types\WorkflowUnconditionalModelInputType::Unconditional->value;

    $workflowUnconditionalModelInput = new \ElevenLabs\Types\WorkflowUnconditionalModelInput([
      'label' => 'label',
      'type' => $workflowUnconditionalModelInputType
    ]);
    $workflowEdgeModelInputForwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputForwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $workflowEdgeModelInputBackwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputBackwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $positionInput = new \ElevenLabs\Types\PositionInput([
      'x' => 6.91,
      'y' => 3.66
    ]);

    $workflowEdgeModelInput = new \ElevenLabs\Types\WorkflowEdgeModelInput([
      'source' => 'source',
      'target' => 'target',
      'forwardCondition' => $workflowEdgeModelInputForwardCondition,
      'backwardCondition' => $workflowEdgeModelInputBackwardCondition,
      'reroutes' => []
    ]);

    $workflowStartNodeModelInputType =
      \ElevenLabs\Types\WorkflowStartNodeModelInputType::Start->value;

    $workflowStartNodeModelInput = new \ElevenLabs\Types\WorkflowStartNodeModelInput([
      'type' => $workflowStartNodeModelInputType,
      'label' => 'label',
      'position' => $positionInput,
      'edgeOrder' => []
    ]);
    $agentWorkflowRequestModelNodesValue = \ElevenLabs\Types\AgentWorkflowRequestModelNodesValue::start(
      $workflowStartNodeModelInput
    );

    $agentWorkflowRequestModel = new \ElevenLabs\Types\AgentWorkflowRequestModel([
      'edges' => [],
      'nodes' => [],
      'preventSubagentLoops' => true
    ]);

    $procedureVersionRef = new \ElevenLabs\Types\ProcedureVersionRef([
      'procedureId' => 'procedure_id',
      'versionId' => 'version_id'
    ]);

    $request = new \ElevenLabs\Agents\Requests\UpdateAgentRequest([
      'enableVersioningIfNotEnabled' => true,
      'branchId' => 'branch_id',
      'includeProcedureGeneratedWorkflowElements' => true,
      'conversationConfig' => $conversationalConfig,
      'platformSettings' => $agentPlatformSettingsRequestModel,
      'workflow' => $agentWorkflowRequestModel,
      'name' => 'name',
      'tags' => [],
      'versionDescription' => 'version_description',
      'procedures' => []
    ]);
    $sdk->agents->update(request: $request, agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PATCH', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testDeleteSendsWireRequest(): void
  {
    $transport = $this->transport(200, '');
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->delete(
      request: new \ElevenLabs\Agents\Requests\DeleteAgentsRequest([
        'force' => true
      ]),
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agents": [
              {
                  "agent_id": "test-value",
                  "name": "test-value",
                  "voice_id": "test-value",
                  "tags": [
                      "test-value"
                  ],
                  "created_at_unix_secs": 1,
                  "updated_at_unix_secs": 1,
                  "access_info": {
                      "is_creator": true,
                      "creator_name": "test-value",
                      "creator_email": "test-value",
                      "role": "admin",
                      "anonymous_access_level_override": "admin",
                      "access_source": "creator"
                  },
                  "last_call_time_unix_secs": 1,
                  "archived": true
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sortDirection = \ElevenLabs\Types\SortDirection::Asc;
    $sortBy = \ElevenLabs\Types\AgentSortBy::Name;
    $sdk->agents->list(
      request: new \ElevenLabs\Agents\Requests\ListAgentsRequest([
        'pageSize' => 30,
        'search' => 'search',
        'archived' => true,
        'showOnlyOwnedAgents' => false,
        'createdByUserId' => 'created_by_user_id',
        'tags' => [],
        'sortDirection' => $sortDirection->value,
        'sortBy' => $sortBy->value,
        'cursor' => 'cursor'
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testDuplicateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Agents\Requests\BodyDuplicateAgentV1ConvaiAgentsAgentIdDuplicatePost(
      [
        'name' => 'name'
      ]
    );
    $sdk->agents->duplicate(request: $request, agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/duplicate$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRunTestsSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "name": "test-value",
          "agent_id": "test-value",
          "branch_id": "test-value",
          "version_id": "test-value",
          "ran_against_draft": true,
          "created_at": 1,
          "folder_id": "test-value",
          "repeat_count": 1,
          "cancelled": true,
          "bucketing_status": "pending",
          "result_groups": [
              {
                  "test_id": "test-value",
                  "test_name": "test-value",
                  "workflow_node_id": "test-value",
                  "buckets": [
                      {
                          "test_run_ids": [
                              "test-value"
                          ],
                          "title": "test-value",
                          "reason": "test-value",
                          "status": "pending"
                      }
                  ]
              }
          ],
          "test_runs": [
              {
                  "test_run_id": "test-value",
                  "test_info": {
                      "dynamic_variables": {
                          "key": "test-value"
                      },
                      "conversation_initiation_source": "unknown",
                      "environment": "test-value",
                      "type": "llm",
                      "success_condition": "test-value"
                  },
                  "test_invocation_id": "test-value",
                  "agent_id": "test-value",
                  "branch_id": "test-value",
                  "version_id": "test-value",
                  "ran_against_draft": true,
                  "workflow_node_id": "test-value",
                  "status": "pending",
                  "agent_responses": [
                      {
                          "role": "user",
                          "message": "test-value",
                          "llm_override": "test-value",
                          "producing_llm": "test-value",
                          "time_in_call_secs": 1,
                          "interrupted": true,
                          "ignored_as_backchannel": true,
                          "platform_event": "user_turn_timeout",
                          "original_message": "test-value",
                          "source_medium": "audio",
                          "source_event_id": 1,
                          "used_static_kb_document_ids": [
                              "test-value"
                          ],
                          "user_identifier": "test-value",
                          "id": "test-value",
                          "created_at_unix_ms": 1
                      }
                  ],
                  "triggered_guardrails": [
                      {
                          "guardrail_type": "custom",
                          "guardrail_name": "test-value",
                          "execution_mode": "streaming"
                      }
                  ],
                  "test_id": "test-value",
                  "test_name": "test-value",
                  "condition_result": {
                      "result": "success"
                  },
                  "last_updated_at_unix": 1,
                  "metadata": {
                      "workspace_id": "test-value",
                      "test_name": "test-value",
                      "ran_by_user_email": "test-value",
                      "test_type": "llm"
                  },
                  "root_folder_id": "test-value",
                  "root_folder_name": "test-value",
                  "environment": "test-value",
                  "credits_used": 1,
                  "charging": {
                      "dev_discount": true,
                      "is_burst": true,
                      "tier": "test-value",
                      "llm_price": 1,
                      "llm_charge": 1,
                      "call_charge": 1,
                      "platform_charge": 1,
                      "platform_price": 1,
                      "free_minutes_consumed": 1,
                      "free_llm_dollars_consumed": 1,
                      "voice_surcharge_charge": 1
                  }
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $singleTestRunRequestModel = new \ElevenLabs\Types\SingleTestRunRequestModel([
      'testId' => 'test_id',
      'workflowNodeId' => 'workflow_node_id',
      'rootFolderId' => 'root_folder_id',
      'rootFolderName' => 'root_folder_name'
    ]);

    $asrQuality = \ElevenLabs\Types\AsrQuality::High->value;

    $asrProvider = \ElevenLabs\Types\AsrProvider::Elevenlabs->value;

    $asrInputFormat = \ElevenLabs\Types\AsrInputFormat::Pcm8000->value;

    $asrConversationalConfig = new \ElevenLabs\Types\AsrConversationalConfig([
      'quality' => $asrQuality,
      'provider' => $asrProvider,
      'userInputAudioFormat' => $asrInputFormat,
      'keywords' => []
    ]);

    $turnEagerness = \ElevenLabs\Types\TurnEagerness::Patient->value;

    $spellingPatience = \ElevenLabs\Types\SpellingPatience::Auto->value;

    $turnModel = \ElevenLabs\Types\TurnModel::TurnV2->value;

    $softTimeoutConfig = new \ElevenLabs\Types\SoftTimeoutConfig([
      'timeoutSeconds' => -1,
      'message' => 'Hhmmmm...yeah.',
      'additionalSoftTimeoutMessages' => [],
      'useLlmGeneratedMessage' => true,
      'randomizeFillers' => true,
      'maxSoftTimeoutsPerGeneration' => 1,
      'pauseAfterFiller' => false,
      'llmGeneratedMessagePromptOverride' => 'llm_generated_message_prompt_override',
      'disableUntilFirstUserMessage' => true
    ]);

    $turnConfig = new \ElevenLabs\Types\TurnConfig([
      'turnTimeout' => 7,
      'initialWaitTime' => 0.06,
      'silenceEndCallTimeout' => -1,
      'turnEagerness' => $turnEagerness,
      'spellingPatience' => $spellingPatience,
      'speculativeTurn' => false,
      'retranscribeOnTurnTimeout' => false,
      'turnModel' => $turnModel,
      'interruptionIgnoreTerms' => [],
      'interruptionIgnoreTermLanguages' => [],
      'mergeWithDefaultIgnoreTerms' => false,
      'transcribeOnDisabledInterruptions' => false,
      'softTimeoutConfig' => $softTimeoutConfig,
      'noisyEnvironmentDetection' => true,
      'noisyEnvironmentMessage' =>
        'Sorry, I am hearing other people around you. Could you move to a quiet place?'
    ]);

    $ttsConversationalModel = \ElevenLabs\Types\TtsConversationalModel::ElevenTurboV2->value;

    $ttsModelFamily = \ElevenLabs\Types\TtsModelFamily::Turbo->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $supportedVoice = new \ElevenLabs\Types\SupportedVoice([
      'label' => 'label',
      'voiceId' => 'voice_id',
      'description' => 'description',
      'language' => 'language',
      'modelFamily' => $ttsModelFamily,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1.1,
      'similarityBoost' => 0.58,
      'cloneStrength' => 0.67,
      'gainDb' => -10.37
    ]);

    $suggestedAudioTag = new \ElevenLabs\Types\SuggestedAudioTag([
      'tag' => 'tag',
      'description' => 'description'
    ]);

    $ttsOutputFormat = \ElevenLabs\Types\TtsOutputFormat::Pcm8000->value;

    $ttsOptimizeStreamingLatency = \ElevenLabs\Types\TtsOptimizeStreamingLatency::Zero->value;

    $textNormalisationType = \ElevenLabs\Types\TextNormalisationType::SystemPrompt->value;

    $pydanticPronunciationDictionaryVersionLocator = new \ElevenLabs\Types\PydanticPronunciationDictionaryVersionLocator(
      [
        'pronunciationDictionaryId' => 'pronunciation_dictionary_id',
        'versionId' => 'version_id'
      ]
    );

    $effectsSpecOutput = new \ElevenLabs\Types\EffectsSpecOutput([
      'filterPresetId' => 'filter_preset_id',
      'distance' => 0.73,
      'environmentId' => 'environment_id',
      'backgroundNoiseId' => 'background_noise_id',
      'sendLevel' => 1,
      'pan' => 0.93
    ]);

    $ttsConversationalConfigOutput = new \ElevenLabs\Types\TtsConversationalConfigOutput([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'cjVigY5qzO86Huf0OWal',
      'supportedVoices' => [],
      'expressiveMode' => true,
      'suggestedAudioTags' => [],
      'agentOutputAudioFormat' => $ttsOutputFormat,
      'optimizeStreamingLatency' => $ttsOptimizeStreamingLatency,
      'stability' => 0.5,
      'speed' => 1,
      'similarityBoost' => 0.8,
      'cloneStrength' => 0.9,
      'gainDb' => 5.35,
      'textNormalisationType' => $textNormalisationType,
      'pronunciationDictionaryLocators' => [],
      'enablePhonemeTags' => true,
      'audioEffects' => $effectsSpecOutput
    ]);

    $clientEvent = \ElevenLabs\Types\ClientEvent::ConversationInitiationMetadata->value;

    $fileInputConfig = new \ElevenLabs\Types\FileInputConfig([
      'enabled' => true,
      'maxFilesInMemory' => 10,
      'maxFilesPerConversation' => 10
    ]);

    $dtmfInputConfig = new \ElevenLabs\Types\DtmfInputConfig([
      'dtmfInputTimeout' => 2,
      'hashTerminator' => true,
      'redactInput' => false
    ]);

    $backgroundSoundSourceType = \ElevenLabs\Types\BackgroundSoundSourceType::Preset->value;

    $backgroundSoundPresetId = \ElevenLabs\Types\BackgroundSoundPresetId::Office2->value;

    $backgroundSoundConfig = new \ElevenLabs\Types\BackgroundSoundConfig([
      'sourceType' => $backgroundSoundSourceType,
      'sourceId' => $backgroundSoundPresetId,
      'volume' => 0.15,
      'crossfadeLoop' => true
    ]);

    $conversationConfigOutput = new \ElevenLabs\Types\ConversationConfigOutput([
      'textOnly' => false,
      'maxDurationSeconds' => 600,
      'maxDurationWarningSeconds' => 9,
      'clientEvents' => [],
      'fileInput' => $fileInputConfig,
      'monitoringEnabled' => false,
      'monitoringEvents' => [],
      'dtmfInputSettings' => $dtmfInputConfig,
      'backgroundSound' => $backgroundSoundConfig,
      'sourceAttribution' => false
    ]);

    $asrConversationalConfigOverride = new \ElevenLabs\Types\AsrConversationalConfigOverride([
      'keywords' => []
    ]);

    $softTimeoutConfigOverride = new \ElevenLabs\Types\SoftTimeoutConfigOverride([
      'message' => 'message',
      'additionalSoftTimeoutMessages' => []
    ]);

    $turnConfigOverride = new \ElevenLabs\Types\TurnConfigOverride([
      'softTimeoutConfig' => $softTimeoutConfigOverride,
      'noisyEnvironmentMessage' => 'noisy_environment_message'
    ]);

    $ttsConversationalConfigOverride = new \ElevenLabs\Types\TtsConversationalConfigOverride([
      'modelId' => $ttsConversationalModel,
      'voiceId' => 'voice_id',
      'supportedVoices' => [],
      'stability' => 4.59,
      'speed' => 6.04,
      'similarityBoost' => 4.81,
      'cloneStrength' => 2.65,
      'gainDb' => 2.71,
      'pronunciationDictionaryLocators' => []
    ]);

    $conversationConfigOverride = new \ElevenLabs\Types\ConversationConfigOverride([
      'textOnly' => true,
      'maxDurationSeconds' => 7
    ]);

    $llm = \ElevenLabs\Types\Llm::Gpt4OMini->value;

    $llmReasoningEffort = \ElevenLabs\Types\LlmReasoningEffort::None->value;

    $knowledgeBaseDocumentType = \ElevenLabs\Types\KnowledgeBaseDocumentType::File->value;

    $documentUsageModeEnum = \ElevenLabs\Types\DocumentUsageModeEnum::Prompt->value;

    $knowledgeBaseLocator = new \ElevenLabs\Types\KnowledgeBaseLocator([
      'type' => $knowledgeBaseDocumentType,
      'name' => 'name',
      'id' => 'id',
      'usageMode' => $documentUsageModeEnum
    ]);

    $promptAgentApiModelOverrideOutput = new \ElevenLabs\Types\PromptAgentApiModelOverrideOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'toolIds' => [],
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => [],
      'knowledgeBase' => []
    ]);

    $agentConfigOverrideOutput = new \ElevenLabs\Types\AgentConfigOverrideOutput([
      'firstMessage' => 'first_message',
      'language' => 'language',
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'prompt' => $promptAgentApiModelOverrideOutput
    ]);

    $conversationConfigClientOverrideOutput = new \ElevenLabs\Types\ConversationConfigClientOverrideOutput(
      [
        'asr' => $asrConversationalConfigOverride,
        'turn' => $turnConfigOverride,
        'tts' => $ttsConversationalConfigOverride,
        'conversation' => $conversationConfigOverride,
        'agent' => $agentConfigOverrideOutput
      ]
    );

    $languagePresetTranslation = new \ElevenLabs\Types\LanguagePresetTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $languagePresetOutput = new \ElevenLabs\Types\LanguagePresetOutput([
      'overrides' => $conversationConfigClientOverrideOutput,
      'firstMessageTranslation' => $languagePresetTranslation,
      'softTimeoutTranslation' => $languagePresetTranslation,
      'noisyEnvironmentMessageTranslation' => $languagePresetTranslation
    ]);

    $vadConfig = new \ElevenLabs\Types\VadConfig();

    $verbosity = \ElevenLabs\Types\Verbosity::Auto->value;

    $outputFormat = \ElevenLabs\Types\OutputFormat::Mp32205032->value;

    $interactionBudget = \ElevenLabs\Types\InteractionBudget::Realtime->value;

    $behaviorOverride = new \ElevenLabs\Types\BehaviorOverride([
      'verbosity' => $verbosity,
      'outputFormat' => $outputFormat,
      'interactionBudget' => $interactionBudget
    ]);

    $subAgentOutputExecutionMode = \ElevenLabs\Types\SubAgentOutputExecutionMode::Immediate->value;

    $objectJsonSchemaPropertyOutputType =
      \ElevenLabs\Types\ObjectJsonSchemaPropertyOutputType::Object->value;

    $literalJsonSchemaPropertyType = \ElevenLabs\Types\Type12::Boolean->value;

    $allowedValues = new \ElevenLabs\Types\AllowedValues([
      'dynamicVariable' => 'dynamic_variable',
      'skipIfMissing' => false
    ]);

    $literalJsonSchemaPropertyConstantValue = 'reprehenderit';

    $objectJsonSchemaPropertyOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $requiredConstraint = new \ElevenLabs\Types\RequiredConstraint([
      'required' => []
    ]);

    $requiredConstraints = new \ElevenLabs\Types\RequiredConstraints([
      'anyOf' => [],
      'allOf' => []
    ]);

    $objectJsonSchemaPropertyOutputAdditionalProperties = new \ElevenLabs\Types\LiteralJsonSchemaProperty(
      [
        'type' => $literalJsonSchemaPropertyType,
        'description' => 'description',
        'enum' => [],
        'isSystemProvided' => true,
        'dynamicVariable' => 'dynamic_variable',
        'allowedValues' => $allowedValues,
        'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
        'constantValue' => $literalJsonSchemaPropertyConstantValue,
        'isOmitted' => true
      ]
    );

    $objectJsonSchemaPropertyOutput = new \ElevenLabs\Types\ObjectJsonSchemaPropertyOutput([
      'description' => 'description',
      'dynamicVariable' => 'dynamic_variable',
      'constantValue' => [],
      'isOmitted' => true,
      'type' => $objectJsonSchemaPropertyOutputType,
      'required' => [],
      'properties' => [],
      'requiredConstraints' => $requiredConstraints,
      'additionalProperties' => $objectJsonSchemaPropertyOutputAdditionalProperties
    ]);

    $subAgentOutput = new \ElevenLabs\Types\SubAgentOutput([
      'executionMode' => $subAgentOutputExecutionMode,
      'timeoutSecs' => 60,
      'agentId' => 'agent_id',
      'branchId' => 'branch_id',
      'description' => 'description',
      'parameters' => $objectJsonSchemaPropertyOutput
    ]);

    $selfSubagentExecutionMode = \ElevenLabs\Types\SelfSubagentExecutionMode::Immediate->value;

    $selfSubagent = new \ElevenLabs\Types\SelfSubagent([
      'executionMode' => $selfSubagentExecutionMode,
      'timeoutSecs' => 60,
      'description' => 'description'
    ]);

    $subagentConfigOutputPreToolSpeech =
      \ElevenLabs\Types\SubagentConfigOutputPreToolSpeech::Force->value;

    $subagentConfigOutput = new \ElevenLabs\Types\SubagentConfigOutput([
      'agents' => [],
      'selfSubagent' => $selfSubagent,
      'preToolSpeech' => $subagentConfigOutputPreToolSpeech
    ]);

    $llmServiceTier = \ElevenLabs\Types\LlmServiceTier::Standard->value;

    $systemToolConfigOutputType = \ElevenLabs\Types\SystemToolConfigOutputType::System->value;

    $toolInterruptionMode = \ElevenLabs\Types\ToolInterruptionMode::Allow->value;

    $preToolSpeechMode = \ElevenLabs\Types\PreToolSpeechMode::Auto->value;

    $dynamicVariableAssignmentSource =
      \ElevenLabs\Types\DynamicVariableAssignmentSource::Response->value;

    $dynamicVariableAssignment = new \ElevenLabs\Types\DynamicVariableAssignment([
      'source' => $dynamicVariableAssignmentSource,
      'dynamicVariable' => 'dynamic_variable',
      'valuePath' => 'value_path',
      'sanitize' => true,
      'preserveNativeType' => false
    ]);

    $toolCallSoundType = \ElevenLabs\Types\ToolCallSoundType::Typing->value;

    $toolCallSoundBehavior = \ElevenLabs\Types\ToolCallSoundBehavior::Auto->value;

    $toolErrorHandlingMode = \ElevenLabs\Types\ToolErrorHandlingMode::Auto->value;

    $largeResultHandling = new \ElevenLabs\Types\LargeResultHandling([
      'enabled' => false,
      'maxTextResultLength' => 244537,
      'maxVoiceResultLength' => 244626
    ]);

    $endCallToolConfigSystemToolType =
      \ElevenLabs\Types\EndCallToolConfigSystemToolType::EndCall->value;

    $endCallToolConfig = new \ElevenLabs\Types\EndCallToolConfig([
      'systemToolType' => $endCallToolConfigSystemToolType
    ]);
    $systemToolConfigOutputParams = \ElevenLabs\Types\SystemToolConfigOutputParams::endCall(
      $endCallToolConfig
    );

    $systemToolConfigOutput = new \ElevenLabs\Types\SystemToolConfigOutput([
      'type' => $systemToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => true,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'params' => $systemToolConfigOutputParams
    ]);

    $builtInToolsOutput = new \ElevenLabs\Types\BuiltInToolsOutput([
      'transferToAgent' => $systemToolConfigOutput,
      'updateState' => $systemToolConfigOutput,
      'endCall' => $systemToolConfigOutput,
      'languageDetection' => $systemToolConfigOutput,
      'transferToNumber' => $systemToolConfigOutput,
      'skipTurn' => $systemToolConfigOutput,
      'playKeypadTouchTone' => $systemToolConfigOutput,
      'voicemailDetection' => $systemToolConfigOutput
    ]);

    $customLlmApiKey = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmMtlsAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $customLlmRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator([
      'secretId' => 'secret_id'
    ]);

    $customLlmapiType = \ElevenLabs\Types\CustomLlmapiType::ChatCompletions->value;

    $customLlm = new \ElevenLabs\Types\CustomLlm([
      'url' => 'url',
      'modelId' => 'model_id',
      'apiKey' => $customLlmApiKey,
      'authConnection' => $customLlmAuthConnection,
      'mtlsAuthConnection' => $customLlmMtlsAuthConnection,
      'requestHeaders' => [],
      'apiVersion' => 'api_version',
      'apiType' => $customLlmapiType
    ]);

    $embeddingModelEnum = \ElevenLabs\Types\EmbeddingModelEnum::E5Mistral7BInstruct->value;

    $searchStrategy = \ElevenLabs\Types\SearchStrategy::Cat->value;

    $knowledgeBaseToolInfo = new \ElevenLabs\Types\KnowledgeBaseToolInfo([
      'enabledStrategies' => []
    ]);

    $ragConfigOutput = new \ElevenLabs\Types\RagConfigOutput([
      'enabled' => true,
      'embeddingModel' => $embeddingModelEnum,
      'maxVectorDistance' => 0.5,
      'maxDocumentsLength' => 50000,
      'maxRetrievedRagChunksCount' => 5,
      'numCandidates' => 4886,
      'queryRewritePromptOverride' => 'query_rewrite_prompt_override',
      'knowledgeBaseToolInfo' => $knowledgeBaseToolInfo,
      'includeSourceUrls' => true
    ]);

    $backupLlmDefaultPreference = \ElevenLabs\Types\BackupLlmDefaultPreference::Default_->value;

    $backupLlmDefault = new \ElevenLabs\Types\BackupLlmDefault([
      'preference' => $backupLlmDefaultPreference
    ]);
    $promptAgentApiModelOutputBackupLlmConfig = \ElevenLabs\Types\PromptAgentApiModelOutputBackupLlmConfig::default(
      $backupLlmDefault
    );

    $webhookToolConfigOutputType = \ElevenLabs\Types\WebhookToolConfigOutputType::Webhook->value;

    $dynamicVariablesConfig = new \ElevenLabs\Types\DynamicVariablesConfig([
      'dynamicVariablePlaceholders' => []
    ]);

    $toolExecutionMode = \ElevenLabs\Types\ToolExecutionMode::Immediate->value;

    $webhookToolApiSchemaConfigOutputRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $webhookToolApiSchemaConfigOutputMethod =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputMethod::Get->value;

    $literalJsonSchemaProperty = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutputPropertiesValue = new \ElevenLabs\Types\LiteralJsonSchemaProperty([
      'type' => $literalJsonSchemaPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => true,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $literalJsonSchemaPropertyConstantValue,
      'isOmitted' => true
    ]);

    $queryParamsJsonSchemaOutput = new \ElevenLabs\Types\QueryParamsJsonSchemaOutput([
      'properties' => [],
      'required' => []
    ]);

    $responseFilterMode = \ElevenLabs\Types\ResponseFilterMode::All->value;

    $responseFilterContentType =
      \ElevenLabs\Types\ResponseFilterContentType::ApplicationJson->value;

    $responseFilter = new \ElevenLabs\Types\ResponseFilter([
      'mode' => $responseFilterMode,
      'filters' => [],
      'contentType' => $responseFilterContentType
    ]);

    $webhookToolApiSchemaConfigOutputContentType =
      \ElevenLabs\Types\WebhookToolApiSchemaConfigOutputContentType::ApplicationJson->value;

    $webhookToolApiSchemaConfigOutputAuthConnection = new \ElevenLabs\Types\AuthConnectionLocator([
      'authConnectionId' => 'auth_connection_id'
    ]);

    $webhookToolApiSchemaConfigOutput = new \ElevenLabs\Types\WebhookToolApiSchemaConfigOutput([
      'requestHeaders' => [],
      'url' => 'url',
      'method' => $webhookToolApiSchemaConfigOutputMethod,
      'pathParamsSchema' => [],
      'queryParamsSchema' => $queryParamsJsonSchemaOutput,
      'requestBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseBodySchema' => $objectJsonSchemaPropertyOutput,
      'responseFilter' => $responseFilter,
      'contentType' => $webhookToolApiSchemaConfigOutputContentType,
      'authResolvedParams' => [],
      'authConnection' => $webhookToolApiSchemaConfigOutputAuthConnection
    ]);

    $webhookToolConfigOutput = new \ElevenLabs\Types\WebhookToolConfigOutput([
      'type' => $webhookToolConfigOutputType,
      'name' => 'name',
      'description' => 'description',
      'responseTimeoutSecs' => 20,
      'disableInterruptions' => false,
      'interruptionMode' => $toolInterruptionMode,
      'forcePreToolSpeech' => false,
      'preToolSpeech' => $preToolSpeechMode,
      'assignments' => [],
      'toolCallSound' => $toolCallSoundType,
      'toolCallSoundBehavior' => $toolCallSoundBehavior,
      'toolErrorHandlingMode' => $toolErrorHandlingMode,
      'largeResultHandling' => $largeResultHandling,
      'dynamicVariables' => $dynamicVariablesConfig,
      'executionMode' => $toolExecutionMode,
      'apiSchema' => $webhookToolApiSchemaConfigOutput,
      'followRedirects' => false,
      'followRedirectsAllowedDomains' => []
    ]);
    $promptAgentApiModelOutputToolsItem = \ElevenLabs\Types\PromptAgentApiModelOutputToolsItem::webhook(
      $webhookToolConfigOutput
    );

    $promptAgentApiModelOutput = new \ElevenLabs\Types\PromptAgentApiModelOutput([
      'prompt' => 'prompt',
      'llm' => $llm,
      'reasoningEffort' => $llmReasoningEffort,
      'serviceTier' => $llmServiceTier,
      'thinkingBudget' => 7,
      'enableReasoningSummary' => true,
      'temperature' => 4.87,
      'maxTokens' => -1,
      'toolIds' => [],
      'toolIdsStrict' => true,
      'builtInTools' => $builtInToolsOutput,
      'enableParallelToolCalls' => true,
      'mcpServerIds' => [],
      'nativeMcpServerIds' => [],
      'knowledgeBase' => [],
      'customLlm' => $customLlm,
      'ignoreDefaultPersonality' => true,
      'rag' => $ragConfigOutput,
      'timezone' => 'timezone',
      'backupLlmConfig' => $promptAgentApiModelOutputBackupLlmConfig,
      'cascadeTimeoutSeconds' => 4,
      'tools' => []
    ]);

    $agentConfig = new \ElevenLabs\Types\AgentConfig([
      'firstMessage' => 'first_message',
      'language' => 'en',
      'hinglishMode' => true,
      'dynamicVariables' => [],
      'disableFirstMessageInterruptions' => false,
      'maxConversationDurationMessage' => 'max_conversation_duration_message',
      'textBehaviorOverrides' => [],
      'subagentConfig' => $subagentConfigOutput,
      'prompt' => $promptAgentApiModelOutput
    ]);

    $conversationalConfig = new \ElevenLabs\Types\ConversationalConfig([
      'asr' => $asrConversationalConfig,
      'turn' => $turnConfig,
      'tts' => $ttsConversationalConfigOutput,
      'conversation' => $conversationConfigOutput,
      'languagePresets' => [],
      'vad' => $vadConfig,
      'agent' => $agentConfig
    ]);

    $promptEvaluationCriteriaType = \ElevenLabs\Types\PromptEvaluationCriteriaType::Prompt->value;

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $criteriaScoringMode = \ElevenLabs\Types\CriteriaScoringMode::Binary->value;

    $promptEvaluationCriteria = new \ElevenLabs\Types\PromptEvaluationCriteria([
      'id' => 'id',
      'name' => 'name',
      'type' => $promptEvaluationCriteriaType,
      'conversationGoalPrompt' => 'conversation_goal_prompt',
      'useKnowledgeBase' => false,
      'scope' => $analysisScope,
      'llm' => $llm,
      'scoringMode' => $criteriaScoringMode,
      'maxScore' => 100,
      'scoreInstructions' => 'score_instructions'
    ]);

    $evaluationSettingsInput = new \ElevenLabs\Types\EvaluationSettingsInput([
      'criteria' => []
    ]);

    $embedVariant = \ElevenLabs\Types\EmbedVariant::Tiny->value;

    $widgetPlacement = \ElevenLabs\Types\WidgetPlacement::TopLeft->value;

    $widgetExpandable = \ElevenLabs\Types\WidgetExpandable::Never->value;

    $orbAvatarType = \ElevenLabs\Types\OrbAvatarType::Orb->value;

    $orbAvatar = new \ElevenLabs\Types\OrbAvatar([
      'type' => $orbAvatarType,
      'color1' => '#2792dc',
      'color2' => '#9ce6e6'
    ]);
    $widgetConfigAvatar = \ElevenLabs\Types\WidgetConfigAvatar::orb($orbAvatar);

    $widgetFeedbackMode = \ElevenLabs\Types\WidgetFeedbackMode::None->value;

    $widgetEndFeedbackType = \ElevenLabs\Types\WidgetEndFeedbackType::Rating->value;

    $widgetEndFeedbackConfig = new \ElevenLabs\Types\WidgetEndFeedbackConfig([
      'type' => $widgetEndFeedbackType
    ]);

    $allowlistItem = new \ElevenLabs\Types\AllowlistItem([
      'hostname' => 'hostname'
    ]);

    $widgetStartCollapsed = \ElevenLabs\Types\WidgetStartCollapsed::Never->value;

    $widgetConfigSyntaxHighlightTheme =
      \ElevenLabs\Types\WidgetConfigSyntaxHighlightTheme::Light->value;

    $widgetTextContents = new \ElevenLabs\Types\WidgetTextContents([
      'mainLabel' => 'main_label',
      'startCall' => 'start_call',
      'startChat' => 'start_chat',
      'newCall' => 'new_call',
      'resumeCall' => 'resume_call',
      'endCall' => 'end_call',
      'endChat' => 'end_chat',
      'muteMicrophone' => 'mute_microphone',
      'changeLanguage' => 'change_language',
      'collapse' => 'collapse',
      'expand' => 'expand',
      'expandWidget' => 'expand_widget',
      'collapseWidget' => 'collapse_widget',
      'dismiss' => 'dismiss',
      'openChat' => 'open_chat',
      'copied' => 'copied',
      'acceptTerms' => 'accept_terms',
      'dismissTerms' => 'dismiss_terms',
      'endChatConfirmationTitle' => 'end_chat_confirmation_title',
      'endChatConfirmationDescription' => 'end_chat_confirmation_description',
      'endCallConfirmationTitle' => 'end_call_confirmation_title',
      'endCallConfirmationDescription' => 'end_call_confirmation_description',
      'endCallConfirm' => 'end_call_confirm',
      'cancelEndConfirmation' => 'cancel_end_confirmation',
      'listeningStatus' => 'listening_status',
      'speakingStatus' => 'speaking_status',
      'connectingStatus' => 'connecting_status',
      'reconnectingStatus' => 'reconnecting_status',
      'chattingStatus' => 'chatting_status',
      'queueWaitingStatus' => 'queue_waiting_status',
      'queueWaitingStatusShort' => 'queue_waiting_status_short',
      'inputLabel' => 'input_label',
      'inputPlaceholder' => 'input_placeholder',
      'inputPlaceholderTextOnly' => 'input_placeholder_text_only',
      'inputPlaceholderNewConversation' => 'input_placeholder_new_conversation',
      'userEndedConversation' => 'user_ended_conversation',
      'agentEndedConversation' => 'agent_ended_conversation',
      'conversationId' => 'conversation_id',
      'errorOccurred' => 'error_occurred',
      'queueTimedOut' => 'queue_timed_out',
      'copyId' => 'copy_id',
      'initiateFeedback' => 'initiate_feedback',
      'requestFollowUpFeedback' => 'request_follow_up_feedback',
      'thanksForFeedback' => 'thanks_for_feedback',
      'thanksForFeedbackDetails' => 'thanks_for_feedback_details',
      'followUpFeedbackPlaceholder' => 'follow_up_feedback_placeholder',
      'submit' => 'submit',
      'goBack' => 'go_back',
      'sendMessage' => 'send_message',
      'textMode' => 'text_mode',
      'voiceMode' => 'voice_mode',
      'voiceModeLabel' => 'voice_mode_label',
      'textModeLabel' => 'text_mode_label',
      'switchedToTextMode' => 'switched_to_text_mode',
      'switchedToVoiceMode' => 'switched_to_voice_mode',
      'copy' => 'copy',
      'download' => 'download',
      'wrap' => 'wrap',
      'agentWorking' => 'agent_working',
      'agentDone' => 'agent_done',
      'agentError' => 'agent_error',
      'attachFile' => 'attach_file',
      'removeFile' => 'remove_file',
      'fileUploadError' => 'file_upload_error',
      'fileTypeUnsupported' => 'file_type_unsupported',
      'fileTooLarge' => 'file_too_large',
      'fileLimitReached' => 'file_limit_reached',
      'typingIndicator' => 'typing_indicator',
      'thinkingStatus' => 'thinking_status',
      'richContentUnavailable' => 'rich_content_unavailable',
      'carouselPrevious' => 'carousel_previous',
      'carouselNext' => 'carousel_next',
      'newMessage' => 'new_message',
      'newMessages' => 'new_messages'
    ]);

    $widgetStyles = new \ElevenLabs\Types\WidgetStyles([
      'base' => 'base',
      'baseHover' => 'base_hover',
      'baseActive' => 'base_active',
      'baseBorder' => 'base_border',
      'baseSubtle' => 'base_subtle',
      'basePrimary' => 'base_primary',
      'baseError' => 'base_error',
      'accent' => 'accent',
      'accentHover' => 'accent_hover',
      'accentActive' => 'accent_active',
      'accentBorder' => 'accent_border',
      'accentSubtle' => 'accent_subtle',
      'accentPrimary' => 'accent_primary',
      'launcherBase' => 'launcher_base',
      'launcherBaseHover' => 'launcher_base_hover',
      'launcherBaseActive' => 'launcher_base_active',
      'launcherBaseBorder' => 'launcher_base_border',
      'launcherBaseSubtle' => 'launcher_base_subtle',
      'launcherBasePrimary' => 'launcher_base_primary',
      'launcherAccent' => 'launcher_accent',
      'launcherAccentHover' => 'launcher_accent_hover',
      'launcherAccentActive' => 'launcher_accent_active',
      'launcherAccentPrimary' => 'launcher_accent_primary',
      'overlayPadding' => 6.93,
      'buttonRadius' => 4.17,
      'inputRadius' => 7.38,
      'bubbleRadius' => 0.95,
      'sheetRadius' => 6.61,
      'compactSheetRadius' => 1.41,
      'dropdownSheetRadius' => 3.51
    ]);

    $widgetLayout = \ElevenLabs\Types\WidgetLayout::Default_->value;

    $widgetTextContentsTranslation = new \ElevenLabs\Types\WidgetTextContentsTranslation([
      'source' => [],
      'text' => []
    ]);

    $widgetTermsTranslation = new \ElevenLabs\Types\WidgetTermsTranslation([
      'sourceHash' => 'source_hash',
      'text' => 'text'
    ]);

    $widgetLanguagePreset = new \ElevenLabs\Types\WidgetLanguagePreset([
      'textContents' => $widgetTextContents,
      'textContentsTranslation' => $widgetTextContentsTranslation,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'termsTranslation' => $widgetTermsTranslation
    ]);

    $widgetConfig = new \ElevenLabs\Types\WidgetConfig([
      'variant' => $embedVariant,
      'placement' => $widgetPlacement,
      'expandable' => $widgetExpandable,
      'avatar' => $widgetConfigAvatar,
      'feedbackMode' => $widgetFeedbackMode,
      'endFeedback' => $widgetEndFeedbackConfig,
      'bgColor' => '#ffffff',
      'textColor' => '#000000',
      'btnColor' => '#000000',
      'btnTextColor' => '#ffffff',
      'borderColor' => '#e1e1e1',
      'focusColor' => '#000000',
      'borderRadius' => 3,
      'btnRadius' => 3,
      'actionText' => 'action_text',
      'startCallText' => 'start_call_text',
      'endCallText' => 'end_call_text',
      'expandText' => 'expand_text',
      'listeningText' => 'listening_text',
      'speakingText' => 'speaking_text',
      'shareablePageText' => 'shareable_page_text',
      'shareablePageShowTerms' => true,
      'termsText' => 'terms_text',
      'termsHtml' => 'terms_html',
      'termsKey' => 'terms_key',
      'showAvatarWhenCollapsed' => true,
      'disableBanner' => false,
      'overrideLink' => 'override_link',
      'markdownLinkAllowedHosts' => [],
      'markdownLinkIncludeWww' => true,
      'markdownLinkAllowHttp' => true,
      'micMutingEnabled' => true,
      'transcriptEnabled' => true,
      'textInputEnabled' => true,
      'conversationModeToggleEnabled' => false,
      'defaultExpanded' => true,
      'alwaysExpanded' => true,
      'dismissible' => true,
      'startCollapsed' => $widgetStartCollapsed,
      'showAgentStatus' => true,
      'showConversationId' => true,
      'stripAudioTags' => true,
      'syntaxHighlightTheme' => $widgetConfigSyntaxHighlightTheme,
      'textContents' => $widgetTextContents,
      'styles' => $widgetStyles,
      'showResizeButton' => true,
      'endConfirmationEnabled' => true,
      'mobileFullscreen' => true,
      'transcriptSpeechSyncEnabled' => true,
      'layout' => $widgetLayout,
      'languageSelector' => true,
      'supportsTextOnly' => true,
      'customAvatarPath' => 'custom_avatar_path',
      'languagePresets' => []
    ]);

    $analysisPropertyType = \ElevenLabs\Types\AnalysisPropertyType::Boolean->value;

    $analysisPropertyConstantValue = 'cillum proiden';

    $analysisProperty = new \ElevenLabs\Types\AnalysisProperty([
      'type' => $analysisPropertyType,
      'description' => 'description',
      'enum' => [],
      'isSystemProvided' => false,
      'dynamicVariable' => 'dynamic_variable',
      'allowedValues' => $allowedValues,
      'allowedValuesDynamicVariable' => 'allowed_values_dynamic_variable',
      'constantValue' => $analysisPropertyConstantValue,
      'isOmitted' => true,
      'name' => 'name',
      'llm' => $llm
    ]);

    $analysisScope = \ElevenLabs\Types\AnalysisScope::Conversation->value;

    $attachedUserEvaluationRefSource =
      \ElevenLabs\Types\AttachedUserEvaluationRefSource::User->value;

    $attachedUserEvaluationRef = new \ElevenLabs\Types\AttachedUserEvaluationRef([
      'source' => $attachedUserEvaluationRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'additionalVersionIds' => [],
      'scope' => $analysisScope,
      'weight' => 1.74
    ]);
    $agentAnalysisItemsInputEvaluationCriteriaItem = \ElevenLabs\Types\AgentAnalysisItemsInputEvaluationCriteriaItem::user(
      $attachedUserEvaluationRef
    );

    $attachedUserDataCollectionRefSource =
      \ElevenLabs\Types\AttachedUserDataCollectionRefSource::User->value;

    $attachedUserDataCollectionRef = new \ElevenLabs\Types\AttachedUserDataCollectionRef([
      'source' => $attachedUserDataCollectionRefSource,
      'analysisItemId' => 'analysis_item_id',
      'versionId' => 'latest',
      'scope' => $analysisScope
    ]);
    $agentAnalysisItemsInputDataCollectionItem = \ElevenLabs\Types\AgentAnalysisItemsInputDataCollectionItem::user(
      $attachedUserDataCollectionRef
    );

    $agentAnalysisItemsInput = new \ElevenLabs\Types\AgentAnalysisItemsInput([
      'evaluationCriteria' => [],
      'dataCollection' => []
    ]);

    $asrConversationalConfigOverrideConfig = new \ElevenLabs\Types\AsrConversationalConfigOverrideConfig(
      [
        'keywords' => false
      ]
    );

    $softTimeoutConfigOverrideConfig = new \ElevenLabs\Types\SoftTimeoutConfigOverrideConfig([
      'message' => true,
      'additionalSoftTimeoutMessages' => true
    ]);

    $turnConfigOverrideConfig = new \ElevenLabs\Types\TurnConfigOverrideConfig([
      'softTimeoutConfig' => $softTimeoutConfigOverrideConfig,
      'noisyEnvironmentMessage' => true
    ]);

    $ttsConversationalConfigOverrideConfig = new \ElevenLabs\Types\TtsConversationalConfigOverrideConfig(
      [
        'modelId' => true,
        'voiceId' => false,
        'supportedVoices' => false,
        'stability' => true,
        'speed' => true,
        'similarityBoost' => true,
        'cloneStrength' => true,
        'gainDb' => true,
        'pronunciationDictionaryLocators' => false
      ]
    );

    $conversationConfigOverrideConfig = new \ElevenLabs\Types\ConversationConfigOverrideConfig([
      'textOnly' => true,
      'maxDurationSeconds' => false
    ]);

    $promptAgentApiModelOverrideConfig = new \ElevenLabs\Types\PromptAgentApiModelOverrideConfig([
      'prompt' => true,
      'llm' => false,
      'reasoningEffort' => false,
      'toolIds' => false,
      'toolIdsStrict' => false,
      'nativeMcpServerIds' => true,
      'knowledgeBase' => false
    ]);

    $agentConfigOverrideConfig = new \ElevenLabs\Types\AgentConfigOverrideConfig([
      'firstMessage' => true,
      'language' => false,
      'maxConversationDurationMessage' => true,
      'prompt' => $promptAgentApiModelOverrideConfig
    ]);

    $conversationConfigClientOverrideConfigInput = new \ElevenLabs\Types\ConversationConfigClientOverrideConfigInput(
      [
        'asr' => $asrConversationalConfigOverrideConfig,
        'turn' => $turnConfigOverrideConfig,
        'tts' => $ttsConversationalConfigOverrideConfig,
        'conversation' => $conversationConfigOverrideConfig,
        'agent' => $agentConfigOverrideConfig
      ]
    );

    $conversationInitiationClientDataConfigInput = new \ElevenLabs\Types\ConversationInitiationClientDataConfigInput(
      [
        'conversationConfigOverride' => $conversationConfigClientOverrideConfigInput,
        'customLlmExtraBody' => false,
        'enableConversationInitiationClientDataFromWebhook' => true,
        'enableStartingWorkflowNodeIdFromClient' => false,
        'enableProcedureIdsFromClient' => false
      ]
    );

    $conversationInitiationClientDataWebhookRequestHeadersValue = new \ElevenLabs\Types\ConvAiSecretLocator(
      [
        'secretId' => 'secret_id'
      ]
    );

    $conversationInitiationClientDataWebhook = new \ElevenLabs\Types\ConversationInitiationClientDataWebhook(
      [
        'url' => 'url',
        'requestHeaders' => []
      ]
    );

    $webhookEventType = \ElevenLabs\Types\WebhookEventType::Transcript->value;

    $webhookTranscriptFormat = \ElevenLabs\Types\WebhookTranscriptFormat::Json->value;

    $convAiWebhooks = new \ElevenLabs\Types\ConvAiWebhooks([
      'postCallWebhookId' => 'post_call_webhook_id',
      'events' => [],
      'transcriptFormat' => $webhookTranscriptFormat,
      'includeEnvelope' => true,
      'excludeTranscript' => false,
      'litePayload' => false,
      'audioAsUrl' => true,
      'sendAudio' => true
    ]);

    $agentWorkspaceOverridesInput = new \ElevenLabs\Types\AgentWorkspaceOverridesInput([
      'conversationInitiationClientDataWebhook' => $conversationInitiationClientDataWebhook,
      'webhooks' => $convAiWebhooks
    ]);

    $attachedTestModel = new \ElevenLabs\Types\AttachedTestModel([
      'testId' => 'test_id',
      'workflowNodeId' => 'workflow_node_id'
    ]);

    $agentTestingSettings = new \ElevenLabs\Types\AgentTestingSettings([
      'attachedTests' => []
    ]);

    $guardrailsV1InputVersion = \ElevenLabs\Types\GuardrailsV1InputVersion::One->value;

    $focusGuardrail = new \ElevenLabs\Types\FocusGuardrail([
      'isEnabled' => true
    ]);

    $promptInjectionGuardrail = new \ElevenLabs\Types\PromptInjectionGuardrail([
      'isEnabled' => true
    ]);

    $syntheticVoiceGuardrail = new \ElevenLabs\Types\SyntheticVoiceGuardrail([
      'isEnabled' => true
    ]);

    $humanVoiceGuardrail = new \ElevenLabs\Types\HumanVoiceGuardrail([
      'isEnabled' => true
    ]);

    $guardrailExecutionMode = \ElevenLabs\Types\GuardrailExecutionMode::Streaming->value;

    $contentThresholdGuardrailThreshold = \ElevenLabs\Types\Threshold2::Low->value;

    $contentThresholdGuardrail = new \ElevenLabs\Types\ContentThresholdGuardrail([
      'isEnabled' => true,
      'threshold' => $contentThresholdGuardrailThreshold
    ]);

    $contentConfig = new \ElevenLabs\Types\ContentConfig([
      'sexual' => $contentThresholdGuardrail,
      'violence' => $contentThresholdGuardrail,
      'harassment' => $contentThresholdGuardrail,
      'selfHarm' => $contentThresholdGuardrail,
      'profanity' => $contentThresholdGuardrail,
      'religionOrPolitics' => $contentThresholdGuardrail,
      'medicalAndLegalInformation' => $contentThresholdGuardrail
    ]);

    $endCallTriggerActionType = \ElevenLabs\Types\EndCallTriggerActionType::EndCall->value;

    $endCallTriggerAction = new \ElevenLabs\Types\EndCallTriggerAction([
      'type' => $endCallTriggerActionType
    ]);
    $contentGuardrailInputTriggerAction = \ElevenLabs\Types\ContentGuardrailInputTriggerAction::endCall(
      $endCallTriggerAction
    );

    $contentGuardrailInput = new \ElevenLabs\Types\ContentGuardrailInput([
      'executionMode' => $guardrailExecutionMode,
      'config' => $contentConfig,
      'triggerAction' => $contentGuardrailInputTriggerAction
    ]);

    $customGuardrailConfigModel =
      \ElevenLabs\Types\CustomGuardrailConfigModel::Gemini25FlashLite->value;

    $customGuardrailConfigTriggerAction = \ElevenLabs\Types\CustomGuardrailConfigTriggerAction::endCall(
      $endCallTriggerAction
    );

    $customGuardrailConfig = new \ElevenLabs\Types\CustomGuardrailConfig([
      'isEnabled' => false,
      'name' => 'name',
      'prompt' => 'prompt',
      'executionMode' => $guardrailExecutionMode,
      'model' => $customGuardrailConfigModel,
      'serviceTier' => $llmServiceTier,
      'historyMessageCount' => 18,
      'triggerAction' => $customGuardrailConfigTriggerAction,
      'includeRationale' => true,
      'evaluateFullResponseOnly' => false
    ]);

    $customGuardrailsConfigInput = new \ElevenLabs\Types\CustomGuardrailsConfigInput([
      'configs' => []
    ]);

    $customGuardrailInput = new \ElevenLabs\Types\CustomGuardrailInput([
      'config' => $customGuardrailsConfigInput
    ]);

    $guardrailsV1Input = new \ElevenLabs\Types\GuardrailsV1Input([
      'version' => $guardrailsV1InputVersion,
      'focus' => $focusGuardrail,
      'promptInjection' => $promptInjectionGuardrail,
      'syntheticVoice' => $syntheticVoiceGuardrail,
      'humanVoice' => $humanVoiceGuardrail,
      'content' => $contentGuardrailInput,
      'custom' => $customGuardrailInput
    ]);

    $authSettings = new \ElevenLabs\Types\AuthSettings([
      'enableAuth' => true,
      'allowlist' => [],
      'requireOriginHeader' => false,
      'shareableToken' => 'shareable_token'
    ]);

    $agentCallLimits = new \ElevenLabs\Types\AgentCallLimits([
      'agentConcurrencyLimit' => -1,
      'dailyLimit' => 100000,
      'burstingEnabled' => true
    ]);

    $agentHoldAudioConfig = new \ElevenLabs\Types\AgentHoldAudioConfig([
      'audioPath' => 'audio_path',
      'audioUrl' => 'audio_url',
      'originalFilename' => 'original_filename',
      'durationSecs' => 4.12,
      'sizeBytes' => 4
    ]);

    $agentQueueingConfig = new \ElevenLabs\Types\AgentQueueingConfig([
      'enabled' => true,
      'waitTimeoutSeconds' => 180,
      'holdAudio' => $agentHoldAudioConfig
    ]);

    $configEntityType = \ElevenLabs\Types\ConfigEntityType::Name->value;

    $conversationHistoryRedactionConfig = new \ElevenLabs\Types\ConversationHistoryRedactionConfig([
      'enabled' => false,
      'entities' => [],
      'excludedDataCollectionIds' => []
    ]);

    $userMemoryScale = \ElevenLabs\Types\UserMemoryScale::Minimal->value;

    $identityVerificationMethod = \ElevenLabs\Types\IdentityVerificationMethod::Unverified->value;

    $identityPolicyRule = new \ElevenLabs\Types\IdentityPolicyRule([
      'verificationMethod' => $identityVerificationMethod
    ]);

    $identityPolicyInput = new \ElevenLabs\Types\IdentityPolicyInput([
      'rules' => [$identityPolicyRule]
    ]);

    $userMemorySettingsInput = new \ElevenLabs\Types\UserMemorySettingsInput([
      'enabled' => false,
      'scale' => $userMemoryScale,
      'identityPolicy' => $identityPolicyInput
    ]);

    $privacyConfigInput = new \ElevenLabs\Types\PrivacyConfigInput([
      'recordVoice' => true,
      'retentionDays' => -1,
      'deleteTranscriptAndPii' => true,
      'deleteAudio' => false,
      'applyToExistingConversations' => true,
      'zeroRetentionMode' => true,
      'conversationHistoryRedaction' => $conversationHistoryRedactionConfig,
      'userMemory' => $userMemorySettingsInput
    ]);

    $agentTrustContext = \ElevenLabs\Types\AgentTrustContext::Unknown->value;

    $topicDiscoverySettings = new \ElevenLabs\Types\TopicDiscoverySettings();

    $sentimentAnalysisSettings = new \ElevenLabs\Types\SentimentAnalysisSettings();

    $alertingMonitorConfig = new \ElevenLabs\Types\AlertingMonitorConfig([
      'enabled' => false,
      'threshold' => 0.02,
      'relativeIncreaseThreshold' => 5.95,
      'minFailureCount' => 5,
      'minHistoryBucketCount' => 4,
      'minSampleCount' => 10,
      'suspectTriggerThreshold' => 8,
      'autoResolveAfterInactiveMinutes' => 10
    ]);

    $alertingWebhookNotifierType = \ElevenLabs\Types\AlertingWebhookNotifierType::Webhook->value;

    $alertingWebhookNotifier = new \ElevenLabs\Types\AlertingWebhookNotifier([
      'type' => $alertingWebhookNotifierType,
      'webhookId' => 'webhook_id'
    ]);
    $alertingSettingsNotifiersItem = \ElevenLabs\Types\AlertingSettingsNotifiersItem::webhook(
      $alertingWebhookNotifier
    );

    $alertingSettings = new \ElevenLabs\Types\AlertingSettings([
      'monitorConfigs' => [],
      'autoResolveAfterInactiveMinutes' => 5,
      'environments' => ['environments'],
      'notifiers' => []
    ]);

    $agentPlatformSettingsRequestModel = new \ElevenLabs\Types\AgentPlatformSettingsRequestModel([
      'evaluation' => $evaluationSettingsInput,
      'widget' => $widgetConfig,
      'dataCollection' => [],
      'dataCollectionScopes' => [],
      'analysisItems' => $agentAnalysisItemsInput,
      'overrides' => $conversationInitiationClientDataConfigInput,
      'workspaceOverrides' => $agentWorkspaceOverridesInput,
      'testing' => $agentTestingSettings,
      'archived' => true,
      'guardrails' => $guardrailsV1Input,
      'summaryLanguage' => 'summary_language',
      'autoTranslateTranscriptToAppLanguage' => false,
      'auth' => $authSettings,
      'callLimits' => $agentCallLimits,
      'queueingConfig' => $agentQueueingConfig,
      'privacy' => $privacyConfigInput,
      'trustContext' => $agentTrustContext,
      'analysisLlm' => $llm,
      'topicDiscovery' => $topicDiscoverySettings,
      'sentimentAnalysis' => $sentimentAnalysisSettings,
      'alerting' => $alertingSettings
    ]);

    $workflowUnconditionalModelInputType =
      \ElevenLabs\Types\WorkflowUnconditionalModelInputType::Unconditional->value;

    $workflowUnconditionalModelInput = new \ElevenLabs\Types\WorkflowUnconditionalModelInput([
      'label' => 'label',
      'type' => $workflowUnconditionalModelInputType
    ]);
    $workflowEdgeModelInputForwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputForwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $workflowEdgeModelInputBackwardCondition = \ElevenLabs\Types\WorkflowEdgeModelInputBackwardCondition::unconditional(
      $workflowUnconditionalModelInput
    );

    $positionInput = new \ElevenLabs\Types\PositionInput([
      'x' => 6.91,
      'y' => 3.66
    ]);

    $workflowEdgeModelInput = new \ElevenLabs\Types\WorkflowEdgeModelInput([
      'source' => 'source',
      'target' => 'target',
      'forwardCondition' => $workflowEdgeModelInputForwardCondition,
      'backwardCondition' => $workflowEdgeModelInputBackwardCondition,
      'reroutes' => []
    ]);

    $workflowStartNodeModelInputType =
      \ElevenLabs\Types\WorkflowStartNodeModelInputType::Start->value;

    $workflowStartNodeModelInput = new \ElevenLabs\Types\WorkflowStartNodeModelInput([
      'type' => $workflowStartNodeModelInputType,
      'label' => 'label',
      'position' => $positionInput,
      'edgeOrder' => []
    ]);
    $agentWorkflowRequestModelNodesValue = \ElevenLabs\Types\AgentWorkflowRequestModelNodesValue::start(
      $workflowStartNodeModelInput
    );

    $agentWorkflowRequestModel = new \ElevenLabs\Types\AgentWorkflowRequestModel([
      'edges' => [],
      'nodes' => [],
      'preventSubagentLoops' => true
    ]);

    $adhocAgentConfigOverrideForTestRequestModel = new \ElevenLabs\Types\AdhocAgentConfigOverrideForTestRequestModel(
      [
        'conversationConfig' => $conversationalConfig,
        'platformSettings' => $agentPlatformSettingsRequestModel,
        'workflow' => $agentWorkflowRequestModel
      ]
    );

    $request = new \ElevenLabs\Agents\Requests\RunAgentTestsRequestModel([
      'name' => 'name',
      'tests' => [$singleTestRunRequestModel],
      'agentConfigOverride' => $adhocAgentConfigOverrideForTestRequestModel,
      'branchId' => 'branch_id',
      'repeatCount' => 1
    ]);
    $sdk->agents->runTests(request: $request, agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/run-tests$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRagIndexOverviewSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "total_used_bytes": 1,
          "total_max_bytes": 1,
          "models": [
              {
                  "model": "e5_mistral_7b_instruct",
                  "used_bytes": 1
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->ragIndexOverview();

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/knowledge-base/rag-index$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testGetDocumentRagIndexesSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "indexes": [
              {
                  "id": "test-value",
                  "model": "e5_mistral_7b_instruct",
                  "status": "new",
                  "progress_percentage": 1,
                  "document_model_index_usage": {
                      "used_bytes": 1
                  }
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->getDocumentRagIndexes(documentationId: '21m00Tcm4TlvDq8ikWAM');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/knowledge-base/[^/]+/rag-index$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testDeleteDocumentRagIndexSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "model": "e5_mistral_7b_instruct",
          "status": "new",
          "progress_percentage": 1,
          "document_model_index_usage": {
              "used_bytes": 1
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->agents->deleteDocumentRagIndex(
      documentationId: '21m00Tcm4TlvDq8ikWAM',
      ragIndexId: '21m00Tcm4TlvDq8ikWAM'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/knowledge-base/[^/]+/rag-index/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  /**
   * @return ClientInterface&object{requests: list<RequestInterface>}
   */
  private function transport(int $status, string $body): ClientInterface
  {
    return new class ($status, $body) implements ClientInterface {
      /** @var list<RequestInterface> */
      public array $requests = [];

      public function __construct(private int $status, private string $body)
      {
      }

      public function sendRequest(RequestInterface $request): ResponseInterface
      {
        $this->requests[] = $request;

        return new \GuzzleHttp\Psr7\Response(
          $this->status,
          ['Content-Type' => 'application/json'],
          $this->body
        );
      }
    };
  }
}
