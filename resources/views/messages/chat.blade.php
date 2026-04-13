<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Contact Admin') }}
    </h2>
  </x-slot>

  <div class="container py-4">
    <div class="card shadow-sm">

      <div class="card-header bg-dark text-white">
        Live Chat
      </div>

      <!-- Messages -->
      <div id="chat-box" class="card-body" style="height: 400px; overflow-y: auto;"></div>

      <!-- Input -->
      <div class="card-footer">
        <form id="chat-form">
          @csrf
          <input type="hidden" id="receiver_id" value="{{ $userId }}">

          <div class="input-group">
            <input type="text" id="message" class="form-control" placeholder="Type a message..." required>
            <button class="btn btn-dark">Send</button>
          </div>
        </form>
      </div>

    </div>
  </div>


  <script>
    let receiverId = document.getElementById('receiver_id').value;
    let chatBox = document.getElementById('chat-box');

    // ✅ Fetch messages every 2 seconds
    function loadMessages() {
      fetch(`/fetch-messages/${receiverId}`)
        .then(res => res.json())
        .then(data => {

          chatBox.innerHTML = '';

          data.forEach(msg => {

            let align = msg.sender_id == {{ auth()->id() }} ? 'text-end' : 'text-start';
            let bg = msg.sender_id == {{ auth()->id() }} ? 'bg-primary text-white' : 'bg-light';

            chatBox.innerHTML += `
                    <div class="${align} mb-2">
                        <span class="p-2 rounded ${bg}">
                            ${msg.message}
                        </span>
                    </div>
                `;
          });

          chatBox.scrollTop = chatBox.scrollHeight;
        });
    }

    // ⏱ Auto refresh
    setInterval(loadMessages, 2000);

    // 🚀 Send message
    document.getElementById('chat-form').addEventListener('submit', function (e) {
      e.preventDefault();

      let message = document.getElementById('message').value;

      fetch("{{ route('send.message') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          receiver_id: receiverId,
          message: message
        })
      })
        .then(() => {
          document.getElementById('message').value = '';
          loadMessages();
        });
    });

    // first load
    loadMessages();
  </script>
</x-app-layout>