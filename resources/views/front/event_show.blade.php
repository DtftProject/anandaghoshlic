@extends('layouts.app')

@section('content')
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="event-heading">
              <h2>{{ $event->title }}</h2>
              <div class="bd-news__meta">
                  <div class="bd-news__meta-item">
                        <span><i class="fa-solid fa-calendar-days"></i>{{ $event->date }}  Time : {{ $event->time }}</span>
                  </div>
                  <div class="bd-news__meta-item">
                        <span><i class="fa-solid fa-location-dot"></i>{{ $event->location }}</span>
                  </div>
              </div>
          </div>
          <div class="event-img">
            <img src="{{ asset('storage/' . $event->image) }}" alt="Event Image">
          </div>
          <div class="event-description">
            <p><p>{{ $event->description }}</p></p>
          </div>
        </div>
      </div>
    </div>
@endsection
