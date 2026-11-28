@use('Dotswan\EagleEyeFilament\Support\Translation')
@use('Dotswan\EagleEyeFilament\Filament\Pages\RecentTracesPage')
<x-filament-panels::page>
    @php($rows = $this->getRows())

    <div class="ee ee-page">
        <x-eagle-eye-filament::page-shell
            active="traces"
            :eyebrow="Translation::get('navigation.activity_log')"
            :title="Translation::get('navigation.traces')"
            :subtitle="Translation::get('pages.recent_traces_summary', ['count' => RecentTracesPage::PER_PAGE])"
        >

        <x-eagle-eye-filament::card :heading="Translation::get('ui.requests')" :subheading="Translation::get('pages.request_trace_explanation')" flush>
            <div class="ee-traces__head">
                <span class="ee-list__count">{{ Translation::get('ui.requests') }}</span>
                <span class="ee-traces__filter-label">{{ Translation::get('detail.labels.channel') }}</span>
                <x-eagle-eye-filament::chip tone="blue">http</x-eagle-eye-filament::chip>
            </div>

            @if([] === $rows)
                <x-eagle-eye-filament::empty :title="Translation::get('ui.no_traces')" :message="Translation::get('pages.no_requests')" />
            @else
                <div class="ee-traces" role="list" aria-label="{{ Translation::get('pages.recent_request_traces') }}">
                    <div class="ee-trace-row ee-trace-row--head" aria-hidden="true">
                        <span></span>
                        <span>{{ Translation::get('detail.sections.request') }}</span>
                        <span>{{ Translation::get('detail.labels.status') }}</span>
                        <span>{{ Translation::get('detail.labels.duration') }}</span>
                        <span>{{ Translation::get('ui.actor') }}</span>
                        <span>{{ Translation::get('ui.when') }}</span>
                        <span>{{ Translation::get('pages.trace_window_events', ['count' => intdiv(RecentTracesPage::EVENT_WINDOW_TAIL_SECONDS, 60)]) }}</span>
                    </div>
                    @foreach($rows as $row)
                        <a class="ee-trace-row" role="listitem" href="{{ $row['url'] }}">
                            <span class="ee-status-dot ee-status-dot--{{ $row['statusTone'] }}" aria-hidden="true"></span>
                            <span class="ee-trace-row__main">
                                <span class="ee-trace-row__title">{{ $row['title'] }}</span>
                                <span class="ee-trace-row__route ee-mono">
                                    {{ $row['method'] ?? '—' }}@if(null !== $row['route']) {{ $row['route'] }}@endif
                                </span>
                            </span>
                            <span class="ee-trace-row__status ee-mono">{{ $row['statusCode'] ?? '—' }}</span>
                            <span class="ee-trace-row__duration ee-mono ee-trace-row__duration--{{ $row['durationTone'] }}">{{ $row['durationLabel'] }}</span>
                            <span class="ee-trace-row__actor">{{ $row['actor'] }}</span>
                            <span class="ee-trace-row__time ee-mono" title="{{ $row['time'] }}">{{ $row['relativeTime'] }}</span>
                            <span class="ee-trace-row__events ee-mono">{{ null === $row['events'] ? '—' : $row['events'] }}</span>
                        </a>
                    @endforeach
                </div>

                @include('eagle-eye-filament::partials.explorer-pagination', ['activityPage' => $this->getActivityPage(), 'variant' => 'full'])
            @endif
        </x-eagle-eye-filament::card>
        </x-eagle-eye-filament::page-shell>
    </div>
</x-filament-panels::page>
