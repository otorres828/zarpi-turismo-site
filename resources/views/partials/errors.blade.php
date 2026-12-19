@if($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 my-4">

    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>

</div>@endif

<div wire:loading.delay role="status" class="fixed top-2 right-2 z-[100] rounded-xl bg-primary px-4 py-2 text-white shadow-lg">Procesando…</div>