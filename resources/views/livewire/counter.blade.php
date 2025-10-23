<div>
    <h1>{{ $count }}</h1>

    <button wire:click='increment'>+</button>
    <button wire:click='decrement'>-</button>

    @if($errors->any())
    <div class="text-red-600">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session()->has('error'))
    <div class="text-red-600">
        {{ session('error') }}
    </div>
    @endif
</div>