@props(['name', 'title' => 'Delete this record?', 'message' => 'This demo only hides it from the screen.', 'action' => null, 'method' => 'DELETE'])

<x-ui.modal :name="$name" :title="$title">
    <p>{{ __($message) }}</p>

    <x-slot name="footer">
        <x-ui.button variant="outline" type="button" x-on:click="$dispatch('close-modal', '{{ $name }}')">{{ __('Cancel') }}</x-ui.button>
        <form method="POST" action="{{ $action ?? url()->current() }}">
            @csrf
            @if (strtoupper($method) !== 'POST')
                @method($method)
            @endif
            <x-ui.button variant="danger" type="submit">{{ __('Delete') }}</x-ui.button>
        </form>
    </x-slot>
</x-ui.modal>
