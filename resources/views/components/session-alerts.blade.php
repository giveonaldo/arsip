<div>
    @if (session()->has('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session()->has('error'))
        <x-alert type="error" :message="session('error')" />
    @endif

    @if (session()->has('file'))
        <x-alert type="error" :message="session('error')" />
    @endif

    @if (session()->has('warning'))
        <x-alert type="warning" :message="session('warning')" />
    @endif
</div>