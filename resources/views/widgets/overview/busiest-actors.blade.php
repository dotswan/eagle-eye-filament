@use('Dotswan\EagleEyeFilament\Support\Translation')
<div class="ee-section">
    <x-eagle-eye-filament::card :heading="Translation::get('widgets.busiest_actors')" :subheading="Translation::get('widgets.busiest_actors_summary')">
        @if($this->backendUnavailable())
            <x-eagle-eye-filament::empty :message="Translation::get('ui.backend_unavailable')" />
        @else
            @php($rows = $this->getRows())

            @if([] === $rows)
                <x-eagle-eye-filament::empty :message="Translation::get('widgets.no_actors_in_range')" />
            @else
                <div class="ee-actors" role="list" aria-label="{{ Translation::get('widgets.busiest_actors') }}">
                    @foreach($rows as $row)
                        @if(null !== $row['url'])
                            <a class="ee-actor" role="listitem" href="{{ $row['url'] }}">
                        @else
                            <div class="ee-actor" role="listitem">
                        @endif
                            <span class="ee-actor__name">{{ $row['actor'] }}</span>
                            <span class="ee-actor__meta">{{ $row['role'] }}</span>
                            <span class="ee-actor__meta ee-mono">{{ Translation::get('ui.event_count', ['count' => $row['events']]) }}</span>
                            @if(null !== $row['errors'])
                                <span class="ee-chip ee-chip--{{ $row['errors'] > 0 ? 'red' : 'neutral' }}">{{ Translation::get('widgets.error_count', ['count' => $row['errors']]) }}</span>
                            @endif
                        @if(null !== $row['url'])
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        @endif
    </x-eagle-eye-filament::card>
</div>
