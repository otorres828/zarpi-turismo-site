<main class="max-w-[1200px] mx-auto px-6 py-8">

@include('partials.errors')

            <div class="mb-10">

                <nav class="flex items-center gap-2 text-sm text-[#637f88] dark:text-gray-400 mb-8">

                    <a href="/" class="hover:text-primary" wire:navigate>Inicio</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <a href="/ayuda" class="hover:text-primary" wire:navigate>Centro de Ayuda</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <span class="font-semibold text-primary">Pago Movil</span>

                </nav>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">

                    <div>

                        <h1 class="text-[#111618] dark:text-white text-3xl md:text-4xl font-extrabold tracking-tight">Pagos
                            y Pago Móvil</h1>
                        <p class="text-[#637f88] dark:text-gray-400 mt-2">Todo lo que necesitas saber sobre métodos de pago
                            nacionales e internacionales.</p>

                    </div>

                    <div class="w-full max-w-[400px]">

                        <label class="flex flex-col w-full h-12">

                            <div class="flex w-full flex-1 items-stretch rounded-xl h-full shadow-sm border border-gray-200 dark:border-gray-700">

                                <div class="text-[#637f88] flex border-none bg-white dark:bg-gray-800 items-center justify-center pl-4 rounded-l-xl">

                                    <span class="material-symbols-outlined text-xl">search</span>

                                </div>

                                <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-xl text-[#111618] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/20 border-none bg-white dark:bg-gray-800 h-full placeholder:text-[#637f88] px-3 text-sm font-normal" placeholder="Buscar en esta categoría...">

                            </div>

                        </label>

                    </div>

                </div>

            </div>

            <div class="flex flex-col lg:flex-row gap-12">

                <div class="flex-1 space-y-4">

@foreach($articles as $item)

<a href="{{ '/ayuda/articulo/' . $item['id'] . '' }}" class="block group p-6 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-primary/50 transition-all cursor-pointer shadow-sm">

                            <div class="flex justify-between items-start gap-4">

                                <div>

                                    <h3 class="text-[#111618] dark:text-white text-lg font-bold group-hover:text-primary transition-colors">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="text-[#637f88] dark:text-gray-400 mt-2 text-sm leading-relaxed">
                                        {{ $item['description'] }}
                                    </p>

                                </div>

                                <span class="material-symbols-outlined text-gray-300 group-hover:text-primary">
                                    arrow_forward_ios
                                </span>

                            </div>

                        </a>

@endforeach

                </div>

                <aside class="w-full lg:w-80 space-y-8">

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">

                        <h2 class="text-[#111618] dark:text-white font-bold mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary">star</span>
                            Artículos Populares
                        </h2>
                        <ul class="space-y-4">
                            <li>
                                <a class="text-sm text-primary hover:underline block font-medium" href="#">Bancos
                                    disponibles para Pago Móvil</a>
                            </li>
                            <li>
                                <a class="text-sm text-primary hover:underline block font-medium" href="#">Límites diarios
                                    de transferencia</a>
                            </li>
                            <li>
                                <a class="text-sm text-primary hover:underline block font-medium" href="#">Uso de Biopago
                                    para boletos</a>
                            </li>
                        </ul>

                    </div>

                    <div class="bg-primary/5 dark:bg-primary/10 rounded-2xl p-6 border border-primary/20">

                        <h2 class="text-[#111618] dark:text-white font-bold mb-2">¿Aún necesitas ayuda?</h2>
                        <p class="text-[#637f88] dark:text-gray-400 text-sm mb-6">Si no encuentras lo que buscas, nuestro
                            equipo está listo para asistirte.</p>

                        <div class="space-y-3">

                            <button class="w-full bg-primary text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 hover:bg-opacity-90 transition-all text-sm">
                                <span class="material-symbols-outlined text-lg">chat_bubble</span>
                                Chat en Vivo
                            </button>

                            <button class="w-full bg-white dark:bg-gray-700 text-primary dark:text-white border border-primary/30 font-bold py-3 rounded-xl flex items-center justify-center gap-2 hover:bg-gray-50 dark:hover:bg-gray-600 transition-all text-sm">
                                <span class="material-symbols-outlined text-lg">mail</span>
                                Enviar Correo
                            </button>

                        </div>

                    </div>

                    <div class="rounded-2xl overflow-hidden h-40 bg-cover bg-center shadow-inner" style="background-image:url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuA3WQv0jbYV000mlKSMZmBY0IOZGYfY4UeTO69vpns9yGFKEsULF9jxzg4kx0qsgG2Oj-deD82PJw2lXsXqrAUj3U4Pqk0BzrQTSO_v9BRhb6dKCN60YFuALDmMP_Zqu0sGNqzRnUozeHLNc9sBN3_sewwGO3EnlF7utBbcNKIe-x1pLL8v4mycHD_w5ZHMj8r3RZue5Y0CysMiSfV5BuJaV8ggBlFVcOpemHRDVFAd41AFjZyagU7nd7aOWSNpNYlwlheWufL7YA&quot;)">

                        <div class="w-full h-full bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">

                            <span class="text-white text-xs font-medium uppercase tracking-wider">
                                Centro de Soporte Parada
                            </span>

                        </div>

                    </div>

                </aside>

            </div>

        </main>