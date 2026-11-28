@use('Dotswan\EagleEyeFilament\Support\Translation')
<div class="ee-section">
    @if($this->backendUnavailable())
        <x-eagle-eye-filament::card :heading="Translation::get('widgets.failures')" :subheading="Translation::get('widgets.failures_summary')">
            <x-eagle-eye-filament::empty :message="Translation::get('ui.backend_unavailable')" />
        </x-eagle-eye-filament::card>
    @else
        @php($alert = $this->getAlert())

        @if(null !== $alert)
            <x-eagle-eye-filament::card :heading="Translation::get('widgets.failures')" :subheading="Translation::get('widgets.failures_summary')">
                <div class="ee-alert">
                    <span class="ee-status-dot ee-status-dot--red" aria-hidden="true"></span>
                    <strong>{{ Translation::get('widgets.failed_traces', ['count' => ($alert['approximate'] ? '≥ ' : '').$alert['count']]) }}</strong>
                    @if(null !== $alert['title'])
                        <span class="ee-detail__muted">{{ $alert['title'] }}</span>
                    @endif
                    <span class="ee-spacer"></span>
                    @if(null !== $alert['url'])
                        <a class="ee-link" href="{{ $alert['url'] }}">{{ Translation::get('widgets.open_latest') }}</a>
                    @endif
                    <a class="ee-link" href="{{ $this->getExplorerUrl() }}">{{ Translation::get('ui.open_explorer') }}</a>
                </div>
            </x-eagle-eye-filament::card>
        @endif
    @endif
</div>
