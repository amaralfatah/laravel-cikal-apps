<section class="no-print">
    <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">

            <a href="{{ action([\Modules\AssetManagement\Http\Controllers\AssetController::class, 'dashboard']) }}"
                style="color: #1d1d1f; text-transform: capitalize;font-size: 25px">
                {{ __('assetmanagement::lang.asset_management') }}
            </a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                @can('asset.view')
                    <li @if (request()->segment(2) == 'dashboard') class="active" @endif>
                        <a
                            href="{{ action([\Modules\AssetManagement\Http\Controllers\AssetController::class, 'dashboard']) }}">
                            @lang('assetmanagement::lang.dashboard')
                        </a>
                    </li>
                    <li @if (request()->segment(2) == 'assets') class="active" @endif>
                        <a href="{{ action([\Modules\AssetManagement\Http\Controllers\AssetController::class, 'index']) }}">
                            @lang('assetmanagement::lang.assets')
                        </a>
                    </li>
                    <li @if (request()->segment(2) == 'revocation') class="active" @endif>
                        <a
                            href="{{ action([\Modules\AssetManagement\Http\Controllers\RevokeAllocatedAssetController::class, 'index']) }}">
                            @lang('assetmanagement::lang.revoked_asset')
                        </a>
                    </li>
                @endcan
                @if (auth()->user()->can('asset.view_all_maintenance') || auth()->user()->can('asset.view_own_maintenance'))
                    <li @if (request()->segment(2) == 'maintenance') class="active" @endif>
                        <a
                            href="{{ action([\Modules\AssetManagement\Http\Controllers\AssetMaitenanceController::class, 'index']) }}">
                            @lang('assetmanagement::lang.asset_maintenance')
                        </a>
                    </li>
                @endif
                @can('only_admin')
                    <li @if (request()->get('type') == 'asset') class="active" @endif>
                        <a href="{{ action([\App\Http\Controllers\TaxonomyController::class, 'index']) . '?type=asset' }}">
                            @lang('assetmanagement::lang.asset_categories')
                        </a>
                    </li>
                    <li @if (request()->segment(2) == 'settings') class="active" @endif>
                        <a
                            href="{{ action([\Modules\AssetManagement\Http\Controllers\AssetSettingsController::class, 'index']) }}">
                            @lang('role.settings')
                        </a>
                    </li>
                @endcan
            </ul>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</section>

<style>
    .container-fluid .nav>li>a {
        float: left;
        padding-left: 20px;
        padding-bottom: 10px;
        position: relative;
    }

    div .container-fluid .nav>li>a {
        padding-left: 0px;
        margin-left: 20px;
        margin-top: 10px;
    }

    .navbar-header {
        padding: 15px;
    }


    @media (min-width: 768px) {

        .container-fluid>.navbar-collapse,
        .container-fluid>.navbar-header,
        .container>.navbar-collapse,
        .container>.navbar-header {
            margin-right: 0;
            padding-top: 20px;
            margin-left: -29px;
            display: contents;
        }
    }

    .container-fluid {
        padding-right: 15px;
        padding-left: 15px;
        margin-right: auto;
        margin-left: auto;
        margin-top: 0px;
        margin-bottom: -22px;
    }

    .box,
    .info-box {
        margin-top: 20px;
        margin-bottom: 20px;
        border: 1px solid #eee !important;
        border-radius: 18px;
    }
</style>
