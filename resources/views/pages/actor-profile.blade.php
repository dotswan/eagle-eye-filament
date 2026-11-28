@use('Dotswan\EagleEyeFilament\Support\Translation')
@use('Dotswan\EagleEyeFilament\Filament\Resources\ActivityLogResource')
@php($entries = $this->getRecentEntries())

<x-filament-panels::page>
    <div class="ee ee-page">
        <x-eagle-eye-filament::page-shell
            active="explorer"
            :eyebrow="Translation::get('ui.actor')"
            :title="$this->getActorLabel()"
            :subtitle="$this->getRoleLabel().' · '.$this->actorType.':'.$this->actorId"
        >
            <x-slot:actions>
                <a class="ee-link" href="{{ $this->getExplorerUrl() }}">{{ Translation::get('ui.open_explorer') }}</a>
            </x-slot:actions>

        <header class="ee-card">
            <div class="ee-card__body ee-row">
                <span class="ee-detail__avatar" aria-hidden="true">{{ $this->getActorInitials() }}</span>
                <div class="ee-stack ee-profile__identity">
                    <strong class="ee-profile__name">{{ $this->getActorLabel() }}</strong>
                    <span class="ee-detail__muted">{{ $this->getRoleLabel() }}</span>
                </div>
                <span class="ee-spacer"></span>
                @if($this->insightsLoaded)
                    @php($lastSeen = $this->getLastSeen())
                    @if(null !== $lastSeen)
                        <span class="ee-detail__muted">{{ Translation::get('pages.actor_last_seen', ['time' => $lastSeen]) }}</span>
                    @endif
                @endif
            </div>
        </header>

        @if(! $this->insightsLoaded)
            <x-eagle-eye-filament::card :heading="Translation::get('ui.statistics')" :subheading="Translation::get('ui.ranges.7d')">
                <div class="ee-facets__loading" wire:init="loadInsights">{{ Translation::get('ui.loading_statistics') }}</div>
            </x-eagle-eye-filament::card>
        @else
            @php($stats = $this->getStats())
            @php($heatmap = $this->getHeatmap())
            @php($topActions = $this->getTopActions())

            @if($this->seriesUnavailable())
                <x-eagle-eye-filament::card :heading="Translation::get('ui.statistics')" :subheading="Translation::get('ui.ranges.7d')">
                    <x-eagle-eye-filament::empty :message="Translation::get('pages.actor_statistics_unsupported')" />
                </x-eagle-eye-filament::card>
            @else
                <x-eagle-eye-filament::card :heading="Translation::get('ui.statistics')" :subheading="Translation::get('ui.ranges.7d')">
                    <x-eagle-eye-filament::stat-grid>
                        <x-eagle-eye-filament::stat :label="Translation::get('ui.events')" :value="$stats['events']" :unit="Translation::get('ui.short_ranges.7d')" />
                        <x-eagle-eye-filament::stat :label="Translation::get('ui.writes')" :value="$stats['writes']" :unit="Translation::get('ui.short_ranges.7d')" />
                        <x-eagle-eye-filament::stat
                            :label="Translation::get('ui.errors')"
                            :value="$stats['errorsAvailable'] ? (($stats['exact'] ? '' : '≈').$stats['errors']) : '—'"
                            :unit="Translation::get('ui.short_ranges.7d')"
                        />
                    </x-eagle-eye-filament::stat-grid>
                </x-eagle-eye-filament::card>

                <x-eagle-eye-filament::card :heading="Translation::get('pages.events_per_hour')" :subheading="Translation::get('pages.actor_heatmap_window')">
                    @if([] === $heatmap['rows'])
                        <x-eagle-eye-filament::empty :message="Translation::get('pages.no_activity_this_week')" />
                    @else
                        <div class="ee-heat">
                            <div class="ee-heat__days" aria-hidden="true">
                                @foreach($heatmap['rows'] as $row)
                                    <span class="ee-heat__day">{{ $row['label'] }}</span>
                                @endforeach
                            </div>
                            <div class="ee-heat__grid">
                                <div class="ee-heat__hours" aria-hidden="true">
                                    @for($hour = 0; $hour < 24; $hour++)
                                        <span>{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}</span>
                                    @endfor
                                </div>
                                <div class="ee-heat__rows">
                                    @foreach($heatmap['rows'] as $row)
                                        <div class="ee-heat__row">
                                            @foreach($row['cells'] as $cell)
                                                <span
                                                    @class(['ee-heat__cell', 'ee-heat__cell--'.$cell['level'] => $cell['level'] > 0])
                                                    title="{{ $cell['label'] }}"
                                                    aria-label="{{ $cell['label'] }}"
                                                ></span>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="ee-heat__legend" aria-hidden="true">
                            <span class="ee-detail__muted">{{ Translation::get('pages.heatmap_less') }}</span>
                            @for($level = 0; $level <= 4; $level++)
                                <span @class(['ee-heat__cell ee-heat__legend-cell', 'ee-heat__cell--'.$level => $level > 0])></span>
                            @endfor
                            <span class="ee-detail__muted">{{ Translation::get('pages.heatmap_more') }}</span>
                        </div>
                    @endif
                </x-eagle-eye-filament::card>
            @endif

            <x-eagle-eye-filament::card :heading="Translation::get('pages.most_used_actions')" :subheading="Translation::get('ui.ranges.7d')">
                @if($this->topActionsUnavailable())
                    <x-eagle-eye-filament::empty :message="Translation::get('pages.actor_ranking_unsupported')" />
                @elseif([] === $topActions)
                    <x-eagle-eye-filament::empty :message="Translation::get('pages.no_actions_this_week')" />
                @else
                    <div class="ee-actions">
                        @foreach($topActions as $row)
                            <div class="ee-actions__row">
                                <span class="ee-actions__label ee-mono">{{ $row['action'] }}</span>
                                <span class="ee-actions__track" role="img" aria-label="{{ Translation::get('ui.event_count_label', ['label' => $row['action'], 'count' => $row['count']]) }}">
                                    <span class="ee-actions__fill" style="width: {{ max(0.0, min(100.0, (float) $row['percent'])) }}%"></span>
                                </span>
                                <span class="ee-actions__count ee-mono">{{ $row['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-eagle-eye-filament::card>
        @endif

        <x-eagle-eye-filament::card :heading="Translation::get('pages.recent_activity')" flush>
            @if([] === $entries)
                <x-eagle-eye-filament::empty :title="Translation::get('pages.no_activity')" :message="Translation::get('pages.no_actor_events')" />
            @else
                <div class="ee-list" role="list" aria-label="{{ Translation::get('pages.recent_activity') }}">
                    @foreach($entries as $entry)
                        <x-eagle-eye-filament::entry-row
                            :entry="$entry"
                            :href="ActivityLogResource::getUrl('view', ['record' => $entry->id])"
                        />
                    @endforeach
                </div>

                @include('eagle-eye-filament::partials.explorer-pagination', ['activityPage' => $this->getActivityPage(), 'variant' => 'full'])
            @endif
        </x-eagle-eye-filament::card>
        </x-eagle-eye-filament::page-shell>
    </div>
</x-filament-panels::page>
