<div class="container">

  @if (session('message'))
    <p class="copy-panel form-message" role="status">{{ session('message') }}</p>
  @endif

  <p class="copy-panel intro">Feed Canary watches your RSS feed and emails you if it’s missing or invalid.</p>

  @if (! empty($feedErrors))
    <div class="form-error" role="alert">
      {{ $feedErrors[0] ?? '' }}
    </div>
  @endif

  <form method="post" wire:submit="create">
    <div class="field">
      <label for="url">Feed URL</label>
      <span class="hint" id="url-hint">A valid RSS or JSON feed.</span>
      <input
        type="url"
        id="url"
        wire:model="url"
        required
        placeholder="https://example.com/feed"
        autocomplete="url"
        autocapitalize="off"
        spellcheck="false"
        @error('url') aria-invalid="true" aria-describedby="url-hint url-error" @else aria-describedby="url-hint" @enderror
      >
      @error('url')
        <p class="field-error" id="url-error">{{ $message }}</p>
      @enderror
    </div>

    <div class="field">
      <label for="email">Email Address</label>
      <span class="hint" id="email-hint">To confirm and activate. No newsletters, no spam.</span>
      <input
        type="email"
        id="email"
        wire:model="email"
        required
        placeholder="you@example.com"
        autocomplete="email"
        autocapitalize="off"
        spellcheck="false"
        @error('email') aria-invalid="true" aria-describedby="email-hint email-error" @else aria-describedby="email-hint" @enderror
      >
      @error('email')
        <p class="field-error" id="email-error">{{ $message }}</p>
      @enderror
    </div>

    <button wire:loading.attr="disabled" wire:target="create">
      <span wire:loading wire:target="create">
        <span class="dots" aria-hidden="true"><i></i><i></i><i></i></span>
        <span class="sr-only">Checking your feed…</span>
      </span>
      <span wire:loading.remove wire:target="create">+ Confirm Feed</span>
    </button>
  </form>

  <x-faq />
</div>
