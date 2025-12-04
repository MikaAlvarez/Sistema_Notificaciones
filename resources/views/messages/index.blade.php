<x-app-layout>

    <div class="max-w-2xl mx-auto mt-8">
        <h2 class="text-2xl font-bold mb-4">Usuarios disponibles</h2>

        <ul class="bg-white shadow rounded-lg divide-y divide-gray-200">
            @forelse($users as $user)
                <li>
                    <a href="{{ route('mensajes.chat', $user->id) }}"
                       class="block px-4 py-3 hover:bg-gray-100 transition">
                        <span class="font-semibold">{{ $user->name }}</span>
                        <span class="text-gray-500 text-sm">
                            ({{ $user->role == 'admin' ? 'Administrador' : 'Empleado' }})
                        </span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-3 text-gray-500">No hay usuarios disponibles.</li>
            @endforelse
        </ul>
    </div>

</x-app-layout>
