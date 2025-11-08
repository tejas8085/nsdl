@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3 border-end">
        <ul class="list-group">
            @foreach($users as $user)
                <li class="list-group-item user-item" data-id="{{ $user->id }}">{{ $user->name }}</li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-9">
        <div id="chat-box" style="height: 400px; overflow-y: scroll;" class="border rounded p-3 mb-2"></div>

        <form id="chat-form">
            <div class="input-group">
                <input type="text" class="form-control" id="message-input" placeholder="Type your message...">
                <button class="btn btn-primary">Send</button>
            </div>
        </form>
    </div>
</div>

<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script>
let receiverId = null;

$('.user-item').click(function() {
    receiverId = $(this).data('id');
    loadMessages();
});

function loadMessages() {
    $.get(`/chat/messages/${receiverId}`, function(messages) {
        $('#chat-box').empty();
        messages.forEach(m => {
            $('#chat-box').append(`<div><b>${m.sender_id == {{ auth()->id() }} ? 'You' : 'Them'}:</b> ${m.message}</div>`);
        });
    });
}

$('#chat-form').submit(function(e) {
    e.preventDefault();
    const msg = $('#message-input').val();
    $.post('/chat/send', {
        _token: '{{ csrf_token() }}',
        receiver_id: receiverId,
        message: msg
    }, function(m) {
        $('#message-input').val('');
        loadMessages();
    });
});

// Real-time updates
Pusher.logToConsole = false;
const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}'
});

const channel = pusher.subscribe('chat-channel');
channel.bind('new-message', function(data) {
    loadMessages();
});
</script>
@endsection
