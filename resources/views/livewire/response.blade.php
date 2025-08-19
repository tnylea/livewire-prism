<div class="space-y-3">
    <h1 class="text-lg">Enter Your Prompt Below</h1>
    @if ($question)
        <div class="space-y-2">
            <h3 class="text-lg mt-2">User</h3>
            <p>{{ $question }}</p>
            <h3 class="text-lg mt-2">Response</h3>
            <p wire:stream="answer">{{ $answer }}</p> 
        </div>
    @endif

    <form wire:submit="submitPrompt">
        <input wire:model="promptInput" type="text" placeholder="Send a message" class="flex-1 py-2 px-3 rounded-md border border-stone-300 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full"  autofocus>
    </form>
</div>