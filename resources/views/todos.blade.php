@extends('layouts.app')

@section('content')
<h2 style="text-align:center;">Google Tasks</h2>

@if(count($tasksList) > 0)
<div style="overflow-x:auto; margin:20px auto; width:90%;">
    <table>
        <tr>
            <th>Task</th>
            <th>Status</th>
            <th>Due Date</th>
        </tr>
        @foreach($tasksList as $task)
        <tr>
            <td>{{ $task->getTitle() }}</td>
            <td style="color: {{ $task->getStatus() === 'completed' ? 'green' : 'orange' }};">
                {{ $task->getStatus() }}
            </td>
            <td>{{ $task->getDue() ? date('Y-m-d H:i', strtotime($task->getDue())) : 'No due date' }}</td>
        </tr>
        @endforeach
    </table>
</div>

<!-- Pagination Links -->
@if($tasksList->hasPages())
<div style="text-align:center; margin-top:20px;">
    @if($tasksList->onFirstPage())
        <span>Previous</span>
    @else
        <a href="{{ $tasksList->previousPageUrl() }}">Previous</a>
    @endif

    @foreach(range(1, $tasksList->lastPage()) as $page)
        @if($page == $tasksList->currentPage())
            <span style="font-weight:bold;">{{ $page }}</span>
        @else
            <a href="{{ $tasksList->url($page) }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($tasksList->hasMorePages())
        <a href="{{ $tasksList->nextPageUrl() }}">Next</a>
    @else
        <span>Next</span>
    @endif
</div>
@endif

@else
<p style="text-align:center; background:#fff3cd; padding:10px; border-radius:5px; width:50%; margin:auto;">No tasks found.</p>
@endif
@endsection
