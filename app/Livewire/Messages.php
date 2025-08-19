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
        ai($userInput, $this->messages, function($stream) {
            $lastIndex = count($this->messages) - 1;
            $this->messages[$lastIndex]['content'] = $stream;
            $this->stream('messages.' . $lastIndex . '.content', $stream, true);
        });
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
