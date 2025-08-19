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
        $this->answer = ai($this->question, function($response){
            $this->stream('answer', $response, true);
        });
    }

    public function render()
    {
        return view('livewire.response');
    }
}
