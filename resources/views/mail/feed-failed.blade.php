@extends('mail.layouts.default')

@section('preheader', 'Your feed seems broken. Here’s where to look.')
@section('headline', 'Uh oh.')

@section('content')
  <p>Your feed at <span class="feed-url">{{ $feed->url }}</span> seems broken.</p>

  <p>We’ll keep checking, and you’ll hear from us as soon as it’s back.</p>

  @include('mail.parts.button', [
    'label' => 'See What’s Wrong',
    'url' => $feed->manageUrl(),
  ])
@endsection

@section('footer')
  @include('mail.parts.manage-footer')
@endsection
