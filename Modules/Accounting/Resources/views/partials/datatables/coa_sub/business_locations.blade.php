{{--accounting::partials.datatables.coa_sub.business_locations--}}
@if (count($row->coaHasLocations))
    @php
        $chunks = $row->coaHasLocations->unique('entity_alias')->chunk(6);
    @endphp

    @foreach ($chunks as $chunk)
        <div style="margin-bottom: 3px">
            @foreach ($chunk as $site)
                <span class="label label-warning">{{ $site->entity_alias }}</span>
            @endforeach
        </div>
    @endforeach
@else
    <div>-</div>
@endif
