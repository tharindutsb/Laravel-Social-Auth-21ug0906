@extends('layouts.app')

@section('content')
<h2 style="text-align:center;">Gmail Messages</h2>

@if(count($messages) > 0)
<div style="overflow-x:auto; margin:20px auto; width:90%;">
    <table>
        <tr>
            <th>Message ID</th>
            <th>Snippet</th>
        </tr>
        @foreach($messages as $message)
        <tr>
            <td>{{ $message->id }}</td>
            <td>{{ $message->snippet }}</td>
        </tr>
        @endforeach
    </table>
</div>

<!-- Pagination Links -->
@if($messages->hasPages())
<div style="text-align:center; margin-top:20px;">
    @if($messages->onFirstPage())
        <span>Previous</span>
    @else
        <a href="{{ $messages->previousPageUrl() }}">Previous</a>
    @endif

    @foreach(range(1, $messages->lastPage()) as $page)
        @if($page == $messages->currentPage())
            <span style="font-weight:bold;">{{ $page }}</span>
        @else
            <a href="{{ $messages->url($page) }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($messages->hasMorePages())
        <a href="{{ $messages->nextPageUrl() }}">Next</a>
    @else
        <span>Next</span>
    @endif
</div>
@endif

@else
<p style="text-align:center; background:#fff3cd; padding:10px; border-radius:5px; width:50%; margin:auto;">No messages found.</p>
@endif
@endsection
