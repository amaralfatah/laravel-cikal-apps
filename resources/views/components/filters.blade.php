<div class="box @if (!empty($class)) {{ $class }} @else box-solid @endif" id="accordion">
    <div class="box-header filter-header" style="cursor: pointer;">
        <h3 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseFilter">
                @if (!empty($icon))
                    {!! $icon !!}
                @else
                    <i aria-hidden="true"></i>
                @endif {{ $title ?? '' }}
            </a>
        </h3>
    </div>
    @php
        if (isMobile()) {
            $closed = true;
        }
    @endphp
    <div id="collapseFilter" class="panel-collapse active collapse @if (empty($closed)) in @endif"
        aria-expanded="true">
        <div class="box-body filter-body" style="margin: 0px !important;">
            {{ $slot }}
        </div>
    </div>
</div>
