@extends('mail.layouts.default')

@section('preheader', 'One click and we’ll start keeping an eye on your feed.')

@section('content')
  <p>Click to confirm your feed at <span class="feed-url">{{ $feed->url }}</span> and start monitoring:</p>

  @include('mail.parts.button', [
    'label' => 'Confirm Feed',
    'url' => $feed->confirmUrl(),
  ])

  <p>If you have no idea why you’ve received this, please ignore it and sorry for the bother!</p>
@endsection
