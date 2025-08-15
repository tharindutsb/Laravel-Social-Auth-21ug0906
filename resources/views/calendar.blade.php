@extends('layouts.app')

@section('content')
<h2 style="text-align:center;">Calendar Events</h2>

@if(count($events) > 0)
<div style="overflow-x:auto; margin:20px auto; width:90%;">
    <table>
        <tr>
            <th>Title</th>
            <th>Start</th>
            <th>End</th>
        </tr>
        @foreach($events as $event)
        <tr>
            <td>{{ $event->getSummary() ?? 'No Title' }}</td>
            <td>{{ $event->getStart()->getDateTime() ?? $event->getStart()->getDate() }}</td>
            <td>{{ $event->getEnd()->getDateTime() ?? $event->getEnd()->getDate() }}</td>
        </tr>
        @endforeach
    </table>
</div>

<!-- Pagination Links -->
@if($events->hasPages())
<div style="text-align:center; margin-top:20px;">
    @if($events->onFirstPage())
        <span>Previous</span>
    @else
        <a href="{{ $events->previousPageUrl() }}">Previous</a>
    @endif

    @foreach(range(1, $events->lastPage()) as $page)
        @if($page == $events->currentPage())
            <span style="font-weight:bold;">{{ $page }}</span>
        @else
            <a href="{{ $events->url($page) }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($events->hasMorePages())
        <a href="{{ $events->nextPageUrl() }}">Next</a>
    @else
        <span>Next</span>
    @endif
</div>
@endif

@else
<p style="text-align:center; background:#fff3cd; padding:10px; border-radius:5px; width:50%; margin:auto;">No upcoming events found.</p>
@endif
@endsection
