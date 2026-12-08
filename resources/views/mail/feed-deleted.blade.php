@extends('mail.layouts.default')

@section('preheader', 'Your feed monitor has been removed.')

@section('content')
  <p>Your check for <span class="feed-url">{{ $feed->url }}</span> has been manually removed.</p>

  <p><strong>Reason:</strong> {{ $reason }}</p>

  <p>Please get in touch if this seems like a mistake, and feel free to re-add your feed!</p>
@endsection
