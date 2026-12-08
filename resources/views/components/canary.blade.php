@props(['mood', 'alt' => '', 'width' => null])
{{--
  A slot for a hand-drawn canary. Renders nothing until
  public/img/canary/{mood}.png exists, so pages and emails stay tidy
  while the drawings are in progress. See docs/illustrations.md.
--}}
@php($path = 'img/canary/'.$mood.'.png')
@if (is_file(public_path($path)))
  <img
    src="{{ url($path) }}"
    alt="{{ $alt }}"
    @if ($width) width="{{ $width }}" @endif
    {{ $attributes }}
  >
@endif
