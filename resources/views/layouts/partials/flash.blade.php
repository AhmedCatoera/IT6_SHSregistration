@if(session('status'))
    <x-alert variant="success" class="mb-4">{{ session('status') }}</x-alert>
@endif
@if(session('error'))
    <x-alert variant="error" class="mb-4">{{ session('error') }}</x-alert>
@endif
@if ($errors->any())
    <x-alert variant="error" class="mb-4">
        <ul class="list-inside list-disc text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
