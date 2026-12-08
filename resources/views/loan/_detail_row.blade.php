{{--
    Partial: _detail_row
    Displays a single label/value pair in the result page.
    @param string $label
    @param string $value
    @param bool   $last   — omits border-bottom on last row
--}}
<div class="d-flex justify-content-between align-items-center py-2
    {{ isset($last) && $last ? '' : 'border-bottom border-custom' }}">
    <span style="font-size: 0.82rem; color: var(--clr-muted);">{{ $label }}</span>
    <span style="font-size: 0.9rem; font-weight: 500;">{{ $value }}</span>
</div>
