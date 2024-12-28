{{--accounting::partials.datatables.coa_sub.business_sites--}}
@if (count($row->coaHasLocations))
    @php
        $chunks = $row->coaHasLocations->chunk(6);
    @endphp

    @foreach ($chunks as $chunk)
        <div style="margin-bottom: 3px">
            @foreach ($chunk as $site)
                <span class="label label-warning">{{ $site->entity_alias }} - {{ $site->site_alias }}</span>
            @endforeach
        </div>
    @endforeach
@else
    <div>-</div>
@endif
