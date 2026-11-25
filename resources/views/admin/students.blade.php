@extends('layouts.app', [
    'pageTitle' => 'Student Management',
    'pageSubtitle' => 'Enroll, track, and manage student records and academic placements'
])

@section('content')
    <div class="space-y-6">
        @livewire('manage-students')
    </div>
@endsection
