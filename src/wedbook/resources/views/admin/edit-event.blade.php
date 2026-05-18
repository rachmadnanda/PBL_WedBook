@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Edit Event</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Event Title *</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $event->title }}" required>
        </div>

        <div class="form-group">
            <label for="date">Event Date *</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $event->date }}" required>
        </div>

        <div class="form-group">
            <label for="time">Event Time *</label>
            <input type="time" name="time" id="time" class="form-control" value="{{ $event->time }}" required>
        </div>

        <div class="form-group">
            <label for="venue">Venue Name *</label>
            <input type="text" name="venue" id="venue" class="form-control" value="{{ $event->venue }}" required>
        </div>

        <div class="form-group">
            <label for="address">Venue Address *</label>
            <textarea name="address" id="address" class="form-control" required>{{ $event->address }}</textarea>
        </div>

        <div class="form-group">
            <label for="google_maps">Google Maps Link</label>
            <input type="url" name="google_maps" id="google_maps" class="form-control" value="{{ $event->google_maps }}">
        </div>

        <div class="form-group">
            <label for="cover_image">Cover Image</label>
            <input type="file" name="cover_image" id="cover_image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Event</button>
    </form>
</div>
@endsection