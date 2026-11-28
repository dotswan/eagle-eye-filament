@use('Dotswan\EagleEyeFilament\Support\Translation')
@if($this->hasActiveFilters())
    <div class="ee-chips">
        @foreach($this->getFilterChips() as $chip)
            <button
                type="button"
                class="ee-chip ee-chip--neutral"
                wire:click="removeFilter(@js($chip['type']), @js($chip['value']))"
                aria-label="{{ Translation::get('explorer.remove_filter', ['label' => $chip['label']]) }}"
            >{{ $chip['label'] }} <span aria-hidden="true">×</span></button>
        @endforeach
        <button type="button" class="ee-link" wire:click="resetFilters">{{ Translation::get('explorer.reset_filters') }}</button>
    </div>
@endif
