<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left side (before: logo + links) -->
            <div class="flex">

                <!-- ❌ Logo removido -->

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Panel') }}
                    </x-nav-link>

                    <x-nav-link :href="route('mensajes.index')" :active="request()->routeIs('mensajes.*')">
                        {{ __('Mensajes') }}
                    </x-nav-link>

                    @if(Auth::user()->role == 'admin')
                        <button
                            onclick="document.getElementById('modal-notificar').classList.remove('hidden')"
                            class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                            Notificar a todos
                        </button>
                    @endif

                </div>
            </div>

            <!-- Right side: Notifications + User dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

            <!-- CAMPANITA -->
            <div class="relative me-4" x-data="{ openNotif: false }">

                <button
                    @click="openNotif = !openNotif; marcarNotificacionesLeidas()"
                    class="relative p-2 rounded-full hover:bg-gray-100 transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 text-gray-700"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9" />
                    </svg>

                <span id="notif-count"
                    class="hidden absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-full">
                    0
                </span>
            </button>

            <!-- Dropdown notificaciones -->
            <div x-show="openNotif"
                @click.away="openNotif = false"
                class="absolute right-0 mt-2 w-64 bg-white border rounded shadow-lg p-2 z-50">

                <h3 class="text-sm font-semibold mb-2">Notificaciones</h3>

                <div id="notif-list" class="space-y-2 max-h-60 overflow-y-auto">
            </div>

        </div>
    </div>
    <script>
        function marcarNotificacionesLeidas() {
            fetch("{{ route('notificaciones.leer') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                }
            })
            .then(() => {
                const count = document.getElementById("notif-count");
                const list  = document.getElementById("notif-list");

                if (count) {
                    count.textContent = 0;   // reiniciar contador
                    count.classList.add("hidden");
                }

                // Opcional: limpiar el listado de notificaciones ya vistas
                // list.innerHTML = "";
            });
        }
    </script>

    
                <!-- USER DROPDOWN -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm
                                   leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700
                                   focus:outline-none transition">

                            <div>
                                {{ Auth::user()->name }}

                                @if(Auth::user()->role == 'admin')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">
                                        Admin
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs">
                                        Empleado
                                    </span>
                                @endif
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Perfil') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Cerrar sesión') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>

                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400
                               hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none"
                         viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open}"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>
            </div>

        </div>
    </div>

    <!-- Responsive Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <!-- Links -->
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Panel') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('mensajes.index')" :active="request()->routeIs('mensajes.*')">
                {{ __('Mensajes') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role == 'admin')
                <button
                    onclick="document.getElementById('modal-notificar').classList.remove('hidden')"
                    class="w-full text-left px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    Notificar a todos
                </button>
            @endif

        </div>

        <!-- User info -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">

                <div class="font-medium text-base text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <!-- Logout -->
            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Cerrar sesión') }}
                    </x-responsive-nav-link>
                </form>

            </div>
        </div>
    </div>

    <!-- MODAL ADMIN -->
    <div id="modal-notificar"
         class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">

        <div class="bg-white p-6 rounded shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">Enviar notificación global</h2>

            <form method="POST" action="{{ route('notificar') }}">
                @csrf

                <textarea name="message"
                          class="w-full border rounded p-2 mb-4"
                          rows="3"
                          placeholder="Escribí el mensaje..."
                          required></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button"
                        onclick="document.getElementById('modal-notificar').classList.add('hidden')"
                        class="bg-gray-300 px-3 py-2 rounded">
                        Cancelar
                    </button>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Enviar
                    </button>
                </div>

            </form>
        </div>

    </div>

</nav>
