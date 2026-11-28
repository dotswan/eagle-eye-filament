@use('Dotswan\EagleEyeFilament\Support\Translation')
<div class="ee-search">
    <form class="ee-search__form" wire:submit="submitSearch" role="search">
        <input
            type="search"
            class="ee-search__input"
            placeholder="{{ Translation::get('explorer.search_placeholder') }}"
            aria-label="{{ Translation::get('explorer.search_activity') }}"
            maxlength="256"
            wire:model="searchInput"
        >
        <button type="submit" class="ee-btn">{{ Translation::get('explorer.search') }}</button>
        <details class="ee-search__help">
            <summary aria-label="{{ Translation::get('explorer.search_token_help') }}">?</summary>
            <ul>
                <li><code>channel:http</code></li>
                <li><code>severity:&gt;=error</code></li>
                <li><code>action:model.updated</code></li>
                <li><code>actor:user:8821</code></li>
                <li><code>subject:CampaignRequest#42</code></li>
                <li><code>{{ Translation::get('explorer.trace_token_example') }}</code></li>
            </ul>
        </details>
    </form>

    @if(null !== $this->getSearchCapabilityMessage())
        <p class="ee-search__hint">{{ $this->getSearchCapabilityMessage() }} {{ Translation::get('explorer.structured_tokens_available') }}</p>
    @endif

    @foreach($this->getSearchErrors() as $error)
        <p class="ee-inline-error" role="alert">{{ $error }}</p>
    @endforeach

    @foreach($this->getSearchWarnings() as $warning)
        <p class="ee-search__warning" role="status">{{ $warning }}</p>
    @endforeach
</div>
