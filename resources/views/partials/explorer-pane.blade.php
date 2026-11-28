@use('Dotswan\EagleEyeFilament\Support\Translation')
@use('Dotswan\EagleEye\Data\ActivityEntry')
<div class="ee-pane">
    @php($entry = $this->getSelectedEntry())

    @if(! $entry instanceof ActivityEntry)
        <div class="ee-pane__empty">
            <x-eagle-eye-filament::empty :title="Translation::get('explorer.no_selection')" :message="Translation::get('explorer.select_event')" />
        </div>
    @else
        @php($changeRows = $this->getChangeRows())
        @php($detailSections = $this->getDetailSections())

        <div class="ee-pane__head">
            <div class="ee-row">
                <x-eagle-eye-filament::chip :tone="$this->entryChannelTone($entry)">{{ $entry->channel->value }}</x-eagle-eye-filament::chip>
                <x-eagle-eye-filament::chip :tone="$this->entrySeverityTone($entry)" outline>{{ $entry->severity->value }}</x-eagle-eye-filament::chip>
                @if('' !== $entry->action)
                    <x-eagle-eye-filament::chip tone="action">{{ $entry->action }}</x-eagle-eye-filament::chip>
                @endif
                <span class="ee-spacer"></span>
                <a class="ee-link" href="{{ $this->getFullPageUrl() }}">{{ Translation::get('explorer.full_page') }}</a>
            </div>
            <h3 class="ee-pane__title">{{ $entry->title }}</h3>
            <div class="ee-pane__meta">
                <span>{{ $entry->loggedAt->format('Y-m-d H:i:s') }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $this->entryActorLabel($entry) }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $this->entryRelativeTime($entry) }}</span>
            </div>
        </div>

        <div x-data="{ tab: 'details' }" x-on:ee-select.window="tab = 'details'" class="ee-pane__tabs">
            <div class="ee-tabs" role="tablist">
                <button type="button" role="tab" class="ee-tabs__item" @click="tab = 'details'" :class="{ 'ee-tabs__item--active': tab === 'details' }" :aria-selected="tab === 'details'">{{ Translation::get('explorer.details') }}</button>
                @if([] !== $changeRows)
                    <button type="button" role="tab" class="ee-tabs__item" @click="tab = 'changes'" :class="{ 'ee-tabs__item--active': tab === 'changes' }" :aria-selected="tab === 'changes'">{{ Translation::get('ui.changes') }}</button>
                @endif
                <button type="button" role="tab" class="ee-tabs__item" @click="tab = 'payload'" :class="{ 'ee-tabs__item--active': tab === 'payload' }" :aria-selected="tab === 'payload'">{{ Translation::get('ui.payload') }}</button>
                <button type="button" role="tab" class="ee-tabs__item" @click="tab = 'context'; $wire.loadContext()" :class="{ 'ee-tabs__item--active': tab === 'context' }" :aria-selected="tab === 'context'">{{ Translation::get('explorer.context') }}</button>
            </div>

            <div class="ee-pane__body" x-show="tab === 'details'">
                @forelse($detailSections as $section)
                    <div class="ee-pane__section">
                        <h4 class="ee-pane__section-title">{{ $section['title'] }}</h4>
                        <div class="ee-kv">
                            @foreach($section['rows'] as $row)
                                <x-eagle-eye-filament::kv-row :label="$row['label']" :value="$row['value']" :mono="$row['mono']" :type="$row['type'] ?? null" :href="$row['href'] ?? null" :truncated="$row['truncated'] ?? false" />
                            @endforeach
                        </div>
                    </div>
                @empty
                    <x-eagle-eye-filament::empty :message="Translation::get('explorer.no_structured_details')" />
                @endforelse

                @php($origin = $this->getOrigin())
                @if([] !== $origin || null !== $this->getTraceUrl())
                    <div class="ee-pane__section">
                        <h4 class="ee-pane__section-title">{{ Translation::get('explorer.origin') }}</h4>
                        <div class="ee-kv">
                            @foreach($origin as $row)
                                <x-eagle-eye-filament::kv-row :label="$row['label']" :value="$row['value']" :mono="$row['mono']" :type="$row['type'] ?? null" :href="$row['href'] ?? null" :truncated="$row['truncated'] ?? false" />
                            @endforeach
                            @if(null !== $this->getTraceUrl())
                                <x-eagle-eye-filament::kv-row :label="Translation::get('ui.trace')">
                                    <a class="ee-link" href="{{ $this->getTraceUrl() }}">{{ $entry->trace->traceId }}</a>
                                </x-eagle-eye-filament::kv-row>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="ee-pane__body" x-show="tab === 'changes'" x-cloak>
                <x-eagle-eye-filament::diff-table
                    variant="stacked"
                    :rows="$changeRows"
                    :empty-message="Translation::get('ui.no_event_changes')"
                />
            </div>

            <div class="ee-pane__body" x-show="tab === 'payload'" x-cloak>
                <x-eagle-eye-filament::code-block
                    :code="$this->getPayloadPreview()"
                    :meta="$this->getPayloadSizeLabel()"
                    copy
                    max-height="320"
                />
            </div>

            <div class="ee-pane__body" x-show="tab === 'context'" x-cloak>
                @if($this->contextLoaded)
                    <div class="ee-pane__section">
                        <h4 class="ee-pane__section-title">{{ Translation::get('explorer.same_trace') }}</h4>
                        @forelse($this->getContextSiblings() as $sibling)
                            <button type="button" class="ee-pane__sibling" @click="$dispatch('ee-select', { id: @js($sibling->id) })">
                                <span class="ee-chip ee-chip--{{ $this->entryChannelTone($sibling) }}">{{ $sibling->channel->value }}</span>
                                <span class="ee-pane__sibling-title">{{ $sibling->title }}</span>
                            </button>
                        @empty
                            <x-eagle-eye-filament::empty :message="Translation::get('explorer.no_other_trace_events')" />
                        @endforelse
                    </div>

                    @if(null !== $this->getSubjectCount())
                        <div class="ee-pane__section">
                            <h4 class="ee-pane__section-title">{{ Translation::get('explorer.subject_history') }}</h4>
                            <p class="ee-pane__meta">
                                {{ Translation::get('ui.event_count', ['count' => ($this->isSubjectCountExact() ? '' : '≈').$this->getSubjectCount()]) }}
                                @if(null !== $this->getSubjectHistoryUrl())
                                    · <a class="ee-link" href="{{ $this->getSubjectHistoryUrl() }}">{{ Translation::get('explorer.open_record_history') }}</a>
                                @endif
                            </p>
                        </div>
                    @endif
                @else
                    <p class="ee-pane__meta">{{ Translation::get('explorer.loading_context') }}</p>
                @endif
            </div>
        </div>

        @if($this->getSealedCount() > 0)
            <div class="ee-pane__sealed">{{ Translation::get('explorer.sealed_count', ['count' => $this->getSealedCount()]) }}</div>
        @endif
    @endif
</div>
