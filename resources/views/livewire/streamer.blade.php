<div x-data class="space-y-3">
    <p wire:stream="output">{{ $output }}</p> 
    <input x-ref="prompt" type="text" placeholder="Send a message" class="flex-1 py-2 px-3 rounded-md border border-stone-300 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full"  autofocus>
    <button wire:click="submit($refs.prompt.value)" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed">
        Send
    </button>
</div>