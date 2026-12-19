{{-- Políticas públicas de embarque y desembarque de la empresa consultada. --}}
@section('title', 'Políticas de Embarque y Desembarque')

<main class="home-container py-8 font-display text-[#091C3B] sm:py-12">

    <article class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <header class="mb-6 border-b border-slate-100 pb-6">

            <p class="mb-2 text-sm font-semibold text-[#0091FF]">{{ $nombreEmpresa }}</p>
            <h1 class="text-2xl font-extrabold sm:text-3xl">Políticas de Embarque y Desembarque</h1>

        </header>

        @if (trim(strip_tags($politicas)) !== '')

            <div class="break-words text-sm leading-relaxed text-slate-600 [&_p]:my-3 [&_h1]:my-5 [&_h1]:text-2xl [&_h2]:my-4 [&_h2]:text-xl [&_h3]:my-3 [&_h3]:text-lg [&_h1]:font-bold [&_h2]:font-bold [&_h3]:font-bold [&_ul]:my-3 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:pl-6 [&_a]:text-[#0091FF] [&_a]:underline [&_table]:my-4 [&_table]:block [&_table]:max-w-full [&_table]:overflow-x-auto [&_td]:border [&_td]:p-2 [&_th]:border [&_th]:p-2">

                {!! $politicas !!}

            </div>

        @else

            <p class="text-sm text-slate-500">La empresa todavía no ha publicado sus políticas de embarque y desembarque.</p>

        @endif

    </article>

</main>
