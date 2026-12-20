{{-- Laravel Day 1, Blade template --}}
{{-- Double curly braces print data safely. --}}
@extends('layouts.app')

@section('content')
    <h1>Students</h1>
    <ul>
        @foreach ($students as $student)
            <li>{{ $student->name }}, {{ $student->class }}</li>
        @endforeach
    </ul>
    @if ($students->isEmpty())
        <p>No students yet.</p>
    @endif
@endsection
