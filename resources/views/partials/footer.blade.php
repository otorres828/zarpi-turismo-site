<footer class="bg-white dark:bg-[#1a1f23] border-t border-[#f0f3f4] dark:border-[#2d3439] pt-16 pb-8 px-6">

            <div class="max-w-[1200px] mx-auto">

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-12 mb-16">

                    <div class="col-span-2">

                        <div class="flex items-center gap-2 mb-6">

                            <div class="bg-cyan-500 p-1 rounded-lg text-white">

                                <svg class="size-5" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4H17.3334V17.3334H30.6666V30.6666H44V44H4V4Z" fill="currentColor"></path>
                                </svg>

                            </div>

                            <h2 class="text-[#111618] dark:text-white text-xl font-heading font-bold tracking-tight">Parada</h2>

                        </div>

                        <p class="text-[#637f88] dark:text-gray-400 max-w-xs mb-6">
                            Conectando a Venezuela un viaje a la vez. La plataforma líder en reserva de pasajes terrestres.
                        </p>

                        <div class="flex gap-4">

                            <div class="size-10 bg-[#f8fafb] dark:bg-[#252b30] rounded-full flex items-center justify-center text-primary cursor-pointer hover:bg-cyan-500 hover:text-white transition-all">

                                <span class="material-symbols-outlined text-xl">share</span>

                            </div>

                            <div class="size-10 bg-[#f8fafb] dark:bg-[#252b30] rounded-full flex items-center justify-center text-primary cursor-pointer hover:bg-cyan-500 hover:text-white transition-all">

                                <span class="material-symbols-outlined text-xl">public</span>

                            </div>

                        </div>

                    </div>

                    <div>

                        <h4 class="font-bold dark:text-white mb-6">Compañía</h4>
                        <ul class="space-y-4 text-sm text-[#637f88] dark:text-gray-400">
                            <li><a class="hover:text-primary transition-colors" href="{{ route('sobre-nosotros') }}">Sobre nosotros</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Carreras</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Prensa</a></li>
                        </ul>

                    </div>

                    <div>

                        <h4 class="font-bold dark:text-white mb-6">Soporte</h4>
                        <ul class="space-y-4 text-sm text-[#637f88] dark:text-gray-400">
                            <li><a class="hover:text-primary transition-colors" href="/ayuda" wire:navigate>Centro de Ayuda</a></li>
                            <li><a class="hover:text-primary transition-colors" href="{{ route('terminos-condiciones') }}">Términos y condiciones</a></li>
                            <li><a class="hover:text-primary transition-colors" href="{{ route('politicas-privacidad') }}">Privacidad</a></li>
                        </ul>

                    </div>

                    <div>

                        <h4 class="font-bold dark:text-white mb-6">Aliados</h4>
                        <ul class="space-y-4 text-sm text-[#637f88] dark:text-gray-400">
                            <li><a class="hover:text-primary transition-colors" href="#">Líneas de Bus</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Afiliados</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">API para Agencias</a></li>
                        </ul>

                    </div>

                </div>

                <div class="border-t border-[#f0f3f4] dark:border-[#2d3439] pt-8 flex flex-col md:flex-row justify-between items-center gap-4">

                    <p class="text-sm text-[#637f88] dark:text-gray-400">© 2024 Parada. Todos los derechos reservados.</p>

                    <div class="flex items-center gap-6">

                        <div class="h-6 w-10 bg-gray-200 dark:bg-gray-700 rounded" data-alt="Payment method logo 1"></div>

                        <div class="h-6 w-10 bg-gray-200 dark:bg-gray-700 rounded" data-alt="Payment method logo 2"></div>

                        <div class="h-6 w-10 bg-gray-200 dark:bg-gray-700 rounded" data-alt="Payment method logo 3"></div>

                    </div>

                </div>

            </div>

        </footer>