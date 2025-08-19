<?php

namespace App\Livewire;

use Livewire\Component;
use Prism\Prism\Prism;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;

class Messages extends Component
{
    public $promptInput = '';
    
    public $messages = [];
    
    public $isStreaming = false;

    public function mount()
    {
        $this->messages = [];
    }

    public function submitPrompt()
    {
        if (empty(trim($this->promptInput))) {
            return;
        }

        $this->messages[] = [
            'type' => 'user',
            'content' => $this->promptInput,
            'timestamp' => now()
        ];

        $userInput = $this->pull('promptInput');
        $this->isStreaming = true;
        
        $this->messages[] = [
            'type' => 'assistant',
            'content' => '',
            'timestamp' => now()
        ];

        $this->js('$wire.streamResponse("' . addslashes($userInput) . '")');
    }

    public function streamResponse($userInput)
    {
        $messageChain = [];
        foreach ($this->messages as $msg) {
            if ($msg['type'] === 'user') {
                $messageChain[] = new UserMessage($msg['content']);
            } elseif ($msg['type'] === 'assistant' && !empty($msg['content'])) {
                $messageChain[] = new AssistantMessage($msg['content']);
            }
        }

        $messageChain[] = new UserMessage($userInput);
        
        $stream = Prism::text()
            ->using('openai', 'gpt-4')
            ->withMessages($messageChain)
            ->asStream();

        $full_message = '';
        $lastIndex = count($this->messages) - 1;
        
        foreach ($stream as $response) {
            $full_message .= $response->text;
            $this->messages[$lastIndex]['content'] = $full_message;
            $this->stream('messages.' . $lastIndex . '.content', $full_message, true);
        }

        $this->isStreaming = false;
    }

    public function clearMessages()
    {
        $this->messages = [];
    }

    public function render()
    {
        return view('livewire.messages');
    }
}
