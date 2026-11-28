@use('Dotswan\EagleEyeFilament\Support\Translation')
<x-filament-widgets::widget>
    <x-filament::section :heading="Translation::get('widgets.activity_timeline')">
        <div class="ee">
            @php($entries = $this->getEntries())
            @if([] === $entries)
                <p class="ee-widget__empty">{{ Translation::get('widgets.no_activity_recorded') }}</p>
            @else
                <ul class="ee-widget">
                    @foreach($entries as $entry)
                        <li class="ee-widget__row">
                            <a class="ee-widget__title" href="{{ $this->getEntryUrl($entry) }}">{{ $entry->title }}</a>
                            <span class="ee-widget__time ee-mono">{{ $entry->loggedAt->format('Y-m-d H:i:s') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @php($historyUrl = $this->getSubjectHistoryUrl())
            @if(null !== $historyUrl)
                <div class="ee-widget__footer">
                    <a class="ee-link" href="{{ $historyUrl }}">{{ Translation::get('widgets.view_full_history') }}</a>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
