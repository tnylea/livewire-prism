<?php

use Prism\Prism\Prism;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;

if (!function_exists('ai')) {
    function ai($userInput, $messages = null, $callback = null)
    {
        $prism = Prism::text()->using('openai', 'gpt-4');
        
        // If messages array is provided, build conversation context
        if (is_array($messages)) {
            // Build message history (excluding last empty assistant message if present)
            $messageHistory = array_slice($messages, 0, -1);
            $messageObjects = [];
            foreach ($messageHistory as $msg) {
                if (is_array($msg) && isset($msg['type'], $msg['content']) && !empty($msg['content'])) {
                    if ($msg['type'] === 'user') {
                        $messageObjects[] = new UserMessage($msg['content']);
                    } elseif ($msg['type'] === 'assistant') {
                        $messageObjects[] = new AssistantMessage($msg['content']);
                    }
                }
            }
            // Add the new user input
            $messageObjects[] = new UserMessage($userInput);
            $stream = $prism->withMessages($messageObjects)->asStream();
        } else {
            // Simple prompt - messages parameter is actually the callback
            $stream = $prism->withPrompt($userInput)->asStream();
            $callback = $messages; // Second param is callback in this case
        }

        $full_response = '';
        foreach ($stream as $response) {
            $full_response .= $response->text;
            if ($callback) {
                $callback($full_response);
            }
        }

        return $full_response;
    }
}