<main class="max-w-[1200px] mx-auto px-6 py-8">
@include('partials.errors')
            <div class="mb-10">
                <nav class="flex items-center gap-2 text-sm text-[#637f88] dark:text-gray-400 mb-8">
                    <a href="/" class="hover:text-primary" wire:navigate>Inicio</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <a href="/ayuda" class="hover:text-primary" wire:navigate>Centro de Ayuda</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <span class="hover:text-primary">Pago Movil</span>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <span class="font-semibold text-primary">{{ $article['title'] }}</span>
                </nav>
                <h1 class="text-[#111618] dark:text-white text-3xl font-extrabold mb-4">{{ $article['title'] }}</h1>
                <article class="prose dark:prose-invert max-w-none">
                    <p>{{ $article['content'] }}</p>
                </article>
                
            </div>
        </main>