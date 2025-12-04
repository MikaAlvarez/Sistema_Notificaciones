<x-app-layout>

    <div class="max-w-2xl mx-auto mt-8">

        <h3 class="text-xl font-bold mb-4">
            Chat con {{ $receiver->name }}
        </h3>

        <div id="messages" class="bg-white shadow p-4 h-96 overflow-y-auto mb-4 rounded-lg">
            @foreach($messages as $msg)
                @if($msg->sender_id == auth()->id())
                    <div class="text-right mb-2">
                        <p class="inline-block bg-blue-600 text-white px-3 py-2 rounded-lg">
                            {{ $msg->content }}
                        </p>
                    </div>
                @else
                    <div class="text-left mb-2">
                        <p class="inline-block bg-gray-200 text-gray-700 px-3 py-2 rounded-lg">
                            <strong>{{ $msg->sender->name }}:</strong> {{ $msg->content }}
                        </p>
                    </div>
                @endif
            @endforeach
        </div>

        <form action="{{ route('mensajes.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">

            <input type="text"
                name="content"
                placeholder="Escribir mensaje..."
                class="flex-1 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300"
                required>

            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Enviar
            </button>
        </form>

    </div>
    <script>
        // Esta función se ejecutará cuando llegue un mensaje por WebSocket
        window.mensajeCallback = function(message) {
            const messagesDiv = document.getElementById('messages');

            // Agregar el mensaje visualmente en la vista
            messagesDiv.innerHTML += `
                <div class="${ message.sender_id == {{ auth()->id() }} ? 'text-right' : 'text-left' } mb-2">
                    <p class="inline-block ${ message.sender_id == {{ auth()->id() }} ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' } px-3 py-2 rounded-lg">
                        ${ message.sender.name ?? 'Usuario' }: ${ message.content }
                    </p>
                </div>
            `;

            // Auto-scroll hacia abajo
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        };
    </script>

        <!-- 🔥 SCRIPT QUE ESCUCHA EL EVENTO -->
    <script>
document.addEventListener('DOMContentLoaded', function () {

    Echo.private("messages.{{ auth()->id() }}")
        .listen(".NewMessageEvent", (event) => {
            console.log("🔥 LLEGÓ EVENTO:", event);

            if (window.mensajeCallback) {
                window.mensajeCallback(event.message);
            }
        });

});
</script>


</x-app-layout>

