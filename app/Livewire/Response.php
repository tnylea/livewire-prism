<?php

namespace App\Livewire;

use Livewire\Component;
use Prism\Prism\Prism;

class Response extends Component
{
    public $promptInput = '';
 
    public $question = '';
 
    public $answer = '';
 
    public function submitPrompt()
    {
        $this->question = $this->pull('promptInput');
        $this->js('$wire.streamResponse()');
    }
 
    public function streamResponse()
    {
        $stream = Prism::text()
            ->using('openai', 'gpt-4')
            ->withPrompt($this->question) // Use the actual question instead of hardcoded text
            ->asStream();

        $full_message = '';
        foreach ($stream as $response) {
            $full_message .= $response->text;
            $this->stream('answer', $full_message, true);
        }

        $this->answer = $full_message;
    }

    public function render()
    {
        return view('livewire.response');
    }
}
