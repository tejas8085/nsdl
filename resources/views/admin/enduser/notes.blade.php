@extends('layouts.app')

@section('title', 'Service Notes')

@section('content')
<div class="container">
    <h2>Service Notes</h2>

    @foreach($notes->groupBy('enduser_id') as $enduserId => $userNotes)
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                {{ $userNotes->first()->enduser->name }} 
                ({{ $userNotes->first()->enduser->email }}) 
                @if($userNotes->first()->enduser->rm)
                    - Regional Manager: {{ $userNotes->first()->enduser->rm->name }}
                @else
                    - RM: Not assigned
                @endif
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Contacted By</th>
                            <th>Description</th>
                            <th>Created At (IST)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($userNotes as $note)
                            <tr>
                                <td>{{ $note->contacted_by }}</td>
                                <td>{{ $note->description }}</td>
                                <td>{{ $note->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    @if($notes->isEmpty())
        <p>No notes found.</p>
    @endif
</div>
@endsection
