@extends('mail.layouts.default')

@section('preheader', 'Your feed is healthy again.')

@section('content')
  <p>Your feed at <span class="feed-url">{{ $feed->url }}</span> is fixed!</p>

  <p>Nothing else to do. We’ll keep listening.</p>
@endsection

@section('footer')
  @include('mail.parts.manage-footer')
@endsection
