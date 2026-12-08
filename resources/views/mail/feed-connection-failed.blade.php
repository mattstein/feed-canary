@extends('mail.layouts.default')

@section('preheader', 'We haven’t been able to reach your feed for a while.')
@section('headline', 'Anybody there?')

@section('content')
  <p>It’s been more than {{ config('app.connection_failure_threshold') / 60 / 60 }} hours since we could last connect to your feed at <span class="feed-url">{{ $feed->url }}</span>.</p>

  <p>If this turns out to be an issue on Feed Canary’s end, you’ll get a notification whenever we’re able to reconnect. Otherwise you may want to make sure your feed exists!</p>

  @include('mail.parts.button', [
    'label' => 'Check on It',
    'url' => $feed->manageUrl(),
  ])
@endsection

@section('footer')
  @include('mail.parts.manage-footer')
@endsection
