@extends('layouts.app')

@section('content')
    <div class="container">
      <div class="row">
          <div class="col-lg-12">
            <div class="event-heading">
              <h2>{{ $blog->title }}</h2>
                @if($blog->image)
                    <div class="event-img">
                        <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="img-fluid rounded">
                    </div>
                @endif
            </div>
            <div class="event-description">
                {!! $blog->description !!}
            </div>
      </div>
    </div>
@endsection
