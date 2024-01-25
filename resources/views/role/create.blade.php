@extends('layouts.app')
@section('title', __('role.add_role'))
@php
    error_reporting(0);
@endphp
@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('role.add_role')</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php
            $pos_settings = !empty(session('business.pos_settings')) ? json_decode(session('business.pos_settings'), true) : [];
        @endphp
        @component('components.widget', ['class' => 'box-primary'])
            {!! Form::open([
                'url' => action([\App\Http\Controllers\RoleController::class, 'store']),
                'method' => 'post',
                'id' => 'role_add_form',
            ]) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::mylabel('name', __('user.role_name') . ':*') !!}
                        {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __('user.role_name')]) !!}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label>@lang('user.permissions'):</label>
                </div>
            </div>

            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#others-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.others')
                    </button>
                    {{-- <h4>@lang( 'lang_v1.others' )</h4> --}}
                </div>
                <div id="others-permissions" class="collapse check-group">

                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        @if (in_array('service_staff', $enabled_modules))
                            <div class="col-md-12">
                                <div class="checkbox">
                                    <label>
                                        {!! Form::checkbox('is_service_staff', 1, false, ['class' => 'input-icheck']) !!} {{ __('restaurant.service_staff') }}
                                    </label>
                                    @show_tooltip(__('restaurant.tooltip_service_staff'))
                                </div>
                            </div>
                        @endif

                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_export_buttons', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_export_buttons') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>

            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#user-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('role.user')
                    </button>
                </div>
                <div id="user-permissions" class="collapse check-group">

                    {{-- <h4>@lang( 'role.user' )</h4> --}}
                    {{-- </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'user.view', false, ['class' => 'input-icheck']) !!} {{ __('role.user.view') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'user.create', false, ['class' => 'input-icheck']) !!} {{ __('role.user.create') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'user.update', false, ['class' => 'input-icheck']) !!} {{ __('role.user.update') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'user.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.user.delete') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#roles-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('user.roles')
                    </button>
                </div>
                <div id="roles-permissions" class="collapse check-group">
                    {{-- <h4>@lang( 'user.roles' )</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'roles.view', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_role') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'roles.create', false, ['class' => 'input-icheck']) !!} {{ __('role.add_role') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'roles.update', false, ['class' => 'input-icheck']) !!} {{ __('role.edit_role') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'roles.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_role') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#supplier-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('role.supplier')
                    </button>
                </div>
                <div id="supplier-permissions" class="collapse check-group">
                    {{-- <h4>@lang('role.supplier')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="radio-group">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[supplier_view]', 'supplier.view', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_supplier') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[supplier_view]', 'supplier.view_own', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_supplier') }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.create', false, ['class' => 'input-icheck']) !!} {{ __('role.supplier.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.update', false, ['class' => 'input-icheck']) !!} {{ __('role.supplier.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'supplier.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.supplier.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#customer-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.customer')
                </button>
            </div>
            <div id="customer-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.customer') @show_tooltip(__('lang_v1.customer_permissions_tooltip'))</h4> --}}
                {{-- </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view]', 'customer.view', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_customer') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view]', 'customer.view_own', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_customer') }}
                            </label>
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view_by_sell]', 'customer_with_no_sell_one_month', false, [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.customer_with_no_sell_one_month') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view_by_sell]', 'customer_with_no_sell_three_month', false, [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.customer_with_no_sell_three_month') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view_by_sell]', 'customer_with_no_sell_six_month', false, [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.customer_with_no_sell_six_month') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view_by_sell]', 'customer_with_no_sell_one_year', false, [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.customer_with_no_sell_one_year') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[customer_view_by_sell]', 'customer_irrespective_of_sell', false, [
                                    'class' => 'input-icheck',
                                ]) !!} {{ __('lang_v1.customer_irrespective_of_sell') }}
                            </label>
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'customer.create', false, ['class' => 'input-icheck']) !!} {{ __('role.customer.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'customer.update', false, ['class' => 'input-icheck']) !!} {{ __('role.customer.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'customer.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.customer.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#product-permissions">
                      <i class="fa fa-chevron-down"></i> @lang('business.product')
                  </button>
              </div>
              <div id="product-permissions" class="collapse check-group">
  
                    {{-- <h4>@lang('business.product')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.view', false, ['class' => 'input-icheck']) !!} {{ __('role.product.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.create', false, ['class' => 'input-icheck']) !!} {{ __('role.product.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.update', false, ['class' => 'input-icheck']) !!} {{ __('role.product.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.product.delete') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'product.opening_stock', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.add_opening_stock') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_purchase_price', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.view_purchase_price') }}
                            </label>
                            @show_tooltip(__('lang_v1.view_purchase_price_tooltip'))
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            @if (in_array('purchases', $enabled_modules) || in_array('stock_adjustment', $enabled_modules))
                <div class="row check_group">
                      <div class="col-md-1">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#purchase-permissions">
                          <i class="fa fa-chevron-down"></i> @lang('role.purchase')
                      </button>
                  </div>
                  <div id="purchase-permissions" class="collapse check-group">
    
                        {{-- <h4>@lang('role.purchase')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox" style="margin-left: 140px ">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_view]', 'purchase.view', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_purchase_n_stock_adjustment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_view]', 'view_own_purchase', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.view_own_purchase_n_stock_adjustment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.create', false, ['class' => 'input-icheck']) !!} {{ __('role.purchase.create') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.update', false, ['class' => 'input-icheck']) !!} {{ __('role.purchase.update') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.purchase.delete') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.payments', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.add_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'edit_purchase_payment', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.edit_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'delete_purchase_payment', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.delete_purchase_payment') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase.update_status', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.update_status') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
                <hr>
            @endif

            @if (!empty($common_settings['enable_purchase_requisition']))
                <div class="row check_group">
                    <div class="col-md-1">
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#requisition-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.purchase_requisition')
                    </button>
                </div>
                <div id="requisition-permissions" class="collapse check-group">

                        {{-- <h4>@lang('lang_v1.purchase_requisition')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox" style="margin-left: 130px">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_requisition_view]', 'purchase_requisition.view_all', false, [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_all_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_requisition_view]', 'purchase_requisition.view_own', false, [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_own_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_requisition.create', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.create_purchase_requisition') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_requisition.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_purchase_requisition') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
              </div>
                <hr>
            @endif

            @if (!empty($common_settings['enable_purchase_order']))
                <div class="row check_group">
                    <div class="col-md-1">
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#order-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.purchase_order')
                    </button>
                </div>
                <div id="order-permissions" class="collapse check-group">

                        {{-- <h4>@lang('lang_v1.purchase_order')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox" style="margin-left: 100px">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_order_view]', 'purchase_order.view_all', false, [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_all_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[purchase_order_view]', 'purchase_order.view_own', false, [
                                        'class' => 'input-icheck',
                                    ]) !!} {{ __('lang_v1.view_own_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_order.create', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.create_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_order.update', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.edit_purchase_order') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_order.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_purchase_order') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
              </div>
                <hr>
            @endif
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#pos_sale-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('sale.pos_sale')
                </button>
            </div>
            <div id="pos_sale-permissions" class="collapse check-group">

                    {{-- <h4>@lang('sale.pos_sale')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (in_array('pos_sale', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'sell.view', false, ['class' => 'input-icheck']) !!} {{ __('role.sell.view') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'sell.create', false, ['class' => 'input-icheck']) !!} {{ __('role.sell.create') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'sell.update', false, ['class' => 'input-icheck']) !!} {{ __('role.sell.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'sell.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.sell.delete') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_product_price_from_pos_screen', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.edit_product_price_from_pos_screen') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_product_discount_from_pos_screen', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.edit_product_discount_from_pos_screen') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_pos_payment', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.add_edit_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'print_invoice', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.print_invoice') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#sale-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('sale.sale')
                </button>
            </div>
            <div id="sale-permissions" class="collapse check-group">

                    {{-- <h4>@lang('sale.sale') @show_tooltip(__('lang_v1.sell_permissions_tooltip'))</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (in_array('add_sale', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[sell_view]', 'direct_sell.view', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_sale') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[sell_view]', 'view_own_sell_only', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_sell_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_paid_sells_only', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_paid_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_due_sells_only', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_due_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_partial_sells_only', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_partially_paid_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'view_overdue_sells_only', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_overdue_sells_only') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.access', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.add_sell') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.update', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.update_sale') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'direct_sell.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_sell') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_commission_agent_sell', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_commission_agent_sell') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'sell.payments', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.add_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_sell_payment', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.edit_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'delete_sell_payment', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.delete_sell_payment') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_product_price_from_sale_screen', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.edit_product_price_from_sale_screen') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_product_discount_from_sale_screen', false, [
                                    'class' => 'input-icheck',
                                ]) !!}
                                {{ __('lang_v1.edit_product_discount_from_sale_screen') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'discount.access', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.discount.access') }}
                            </label>
                        </div>
                    </div>
                    @if (in_array('types_of_service', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'access_types_of_service', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_types_of_service') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_sell_return', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_all_sell_return') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_own_sell_return', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_own_sell_return') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_invoice_number', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.add_edit_invoice_number') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
          </div>
            <hr>
            @if (!empty($pos_settings['enable_sales_order']))
                <div class="row check_group">
                    <div class="col-md-1">
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#sales_order-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.sales_order')
                    </button>
                </div>
                <div id="sales_order-permissions" class="collapse check-group">
    
                        {{-- <h4>@lang('lang_v1.sales_order')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[so_view]', 'so.view_all', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[so_view]', 'so.view_own', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.create', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.create_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.update', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.edit_so') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'so.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_so') }}
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
              </div>
                <hr>
            @endif
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#draft-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('sale.draft')
                </button>
            </div>
            <div id="draft-permissions" class="collapse check-group">

                    {{-- <h4>@lang('sale.draft')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[draft_view]', 'draft.view_all', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_drafts') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[draft_view]', 'draft.view_own', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_drafts') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'draft.update', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.edit_draft') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'draft.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_draft') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#quotation-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('lang_v1.quotation')
                </button>
            </div>
            <div id="quotation-permissions" class="collapse check-group">

                    {{-- <h4>@lang('lang_v1.quotation')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[quotation_view]', 'quotation.view_all', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_all_quotations') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[quotation_view]', 'quotation.view_own', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_own_quotations') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'quotation.update', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.edit_quotation') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'quotation.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_quotation') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#shipments-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('lang_v1.shipments')
                </button>
            </div>
            <div id="shipments-permissions" class="collapse check-group">

                    {{-- <h4>@lang('lang_v1.shipments')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[shipping_view]', 'access_shipping', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.access_all_shipments') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::radio('radio_option[shipping_view]', 'access_own_shipping', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.access_own_shipping') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_pending_shipments_only', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.access_pending_shipments_only') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_commission_agent_shipping', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.access_commission_agent_shipping') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#cash_register-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('cash_register.cash_register')
                </button>
            </div>
            <div id="cash_register-permissions" class="collapse check-group">

                    {{-- <h4>@lang('cash_register.cash_register')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_cash_register', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_cash_register') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'close_cash_register', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.close_cash_register') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>

            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#brand-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.brand')
                </button>
            </div>
            <div id="brand-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.brand')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.view', false, ['class' => 'input-icheck']) !!} {{ __('role.brand.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.create', false, ['class' => 'input-icheck']) !!} {{ __('role.brand.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.update', false, ['class' => 'input-icheck']) !!} {{ __('role.brand.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'brand.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.brand.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#tax_rate-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.tax_rate')
                </button>
            </div>
            <div id="tax_rate-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.tax_rate')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.view', false, ['class' => 'input-icheck']) !!} {{ __('role.tax_rate.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.create', false, ['class' => 'input-icheck']) !!} {{ __('role.tax_rate.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.update', false, ['class' => 'input-icheck']) !!} {{ __('role.tax_rate.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_rate.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.tax_rate.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#Payment-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('Payment')
                </button>
            </div>

            <div id="Payment-permissions" class="collapse check-group">

                    {{-- <h4>@lang('Payment')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'payment.view', false, ['class' => 'input-icheck']) !!} {{ __('Payment View') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'payment.create', false, ['class' => 'input-icheck']) !!} {{ __('Payment Create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'payment.update', false, ['class' => 'input-icheck']) !!} {{ __('Payment Update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'payment.delete', false, ['class' => 'input-icheck']) !!} {{ __('Payment Delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#Treasury-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('Treasury')
                </button>
            </div>
            <div id="Treasury-permissions" class="collapse check-group">

                    {{-- <h4>@lang('Treasury')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'treasury.view', false, ['class' => 'input-icheck']) !!} {{ __('Treasury View') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'treasury.create', false, ['class' => 'input-icheck']) !!} {{ __('Treasury Create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'treasury.update', false, ['class' => 'input-icheck']) !!} {{ __('Treasury Update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'treasury.delete', false, ['class' => 'input-icheck']) !!} {{ __('Treasury Delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>

            <hr>

            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse"
                            data-target="#accountability-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.accountability_menu')
                    </button>
                </div>
                <div id="accountability-permissions" class="collapse check-group">
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.view', false, ['class' => 'input-icheck']) !!} {{ __('Accountability View') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.create', false, ['class' => 'input-icheck']) !!} {{ __('Accountability Create') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.update', false, ['class' => 'input-icheck']) !!} {{ __('Accountability Update') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.delete', false, ['class' => 'input-icheck']) !!} {{ __('Accountability Delete') }}
                                </label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.view_entities_self', false, ['class' => 'input-icheck']) !!} {{ __('Accountability View Entities Data') }}
                                </label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'accountability.view_only_self', false, ['class' => 'input-icheck']) !!} {{ __('Accountability View Self Only') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="row check_group">
                <div class="col-md-1">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#fta-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.fta')
                    </button>
                </div>
                <div id="fta-permissions" class="collapse check-group">
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.view', false, ['class' => 'input-icheck']) !!} {{ __('FTA View') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.create', false, ['class' => 'input-icheck']) !!} {{ __('FTA Create') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.update', false, ['class' => 'input-icheck']) !!} {{ __('FTA Update') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.delete', false, ['class' => 'input-icheck']) !!} {{ __('FTA Delete') }}
                                </label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.view_entities_self', false, ['class' => 'input-icheck']) !!} {{ __('FTA View Entities Data') }}
                                </label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'fta.view_only_self', false, ['class' => 'input-icheck']) !!} {{ __('FTA View Self Only') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#unit-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.unit')
                </button>
            </div>


                <div id="unit-permissions" class="collapse check-group">

                  
                    {{-- <h4>@lang('role.unit')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.view', false, ['class' => 'input-icheck']) !!} {{ __('role.unit.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.create', false, ['class' => 'input-icheck']) !!} {{ __('role.unit.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.update', false, ['class' => 'input-icheck']) !!} {{ __('role.unit.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'unit.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.unit.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#category-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('category.category')
                </button>
            </div>
            <div id="category-permissions" class="collapse check-group">

                    {{-- <h4>@lang('category.category')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.view', false, ['class' => 'input-icheck']) !!} {{ __('role.category.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.create', false, ['class' => 'input-icheck']) !!} {{ __('role.category.create') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.update', false, ['class' => 'input-icheck']) !!} {{ __('role.category.update') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'category.delete', false, ['class' => 'input-icheck']) !!} {{ __('role.category.delete') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#report-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.report')
                </button>
            </div>
            <div id="report-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.report')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (in_array('purchases', $enabled_modules) ||
                            in_array('add_sale', $enabled_modules) ||
                            in_array('pos_sale', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'purchase_n_sell_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.purchase_n_sell_report.view') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'tax_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.tax_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'contacts_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.contacts_report.view') }}
                            </label>
                        </div>
                    </div>
                    @if (in_array('expenses', $enabled_modules))
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.expense_report.view') }}
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'profit_loss_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.profit_loss_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'stock_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.stock_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'trending_product_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.trending_product_report.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'register_report.view', false, ['class' => 'input-icheck']) !!} {{ __('role.register_report.view') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'sales_representative.view', false, ['class' => 'input-icheck']) !!} {{ __('role.sales_representative.view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'view_product_stock_value', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.view_product_stock_value') }}
                            </label>
                        </div>
                    </div>

                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-1">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#settings-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.settings')
                </button>
            </div>
            <div id="settings-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.settings')</h4>
                </div> --}}
                <div class="col-md-2">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                        </label>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'business_settings.access', false, ['class' => 'input-icheck']) !!} {{ __('role.business_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'barcode_settings.access', false, ['class' => 'input-icheck']) !!} {{ __('role.barcode_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'invoice_settings.access', false, ['class' => 'input-icheck']) !!} {{ __('role.invoice_settings.access') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_printers', false, ['class' => 'input-icheck']) !!}
                                {{ __('lang_v1.access_printers') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            @if (in_array('expenses', $enabled_modules))
                <hr>
                <div class="row check_group">
                    <div class="col-md-1">
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#expense-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('lang_v1.expense')
                    </button>
                </div>
                <div id="expense-permissions" class="collapse check-group">
    
                        {{-- <h4>@lang('lang_v1.expense')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[expense_view]', 'all_expense.access', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_all_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[expense_view]', 'view_own_expense', false, ['class' => 'input-icheck']) !!}
                                    {{ __('lang_v1.view_own_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.add', false, ['class' => 'input-icheck']) !!} {{ __('expense.add_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.edit', false, ['class' => 'input-icheck']) !!} {{ __('expense.edit_expense') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'expense.delete', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_expense') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            @endif
            <hr>
            <div class="row check_group">
                <div class="col-md-3">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#dashboard-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('role.dashboard')
                </button>
            </div>
            <div id="dashboard-permissions" class="collapse check-group">

                    {{-- <h4>@lang('role.dashboard') @show_tooltip(__('tooltip.dashboard_permission'))</h4> --}}
                {{-- </div> --}}
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'dashboard.data', true, ['class' => 'input-icheck']) !!} {{ __('role.dashboard.data') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            <div class="row check_group">
                <div class="col-md-3">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#account-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('account.account')
                </button>
            </div>
            <div id="account-permissions" class="collapse check-group">

                    {{-- <h4>@lang('account.account')</h4>
                </div> --}}
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'account.access', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_accounts') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'edit_account_transaction', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.edit_account_transaction') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'delete_account_transaction', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.delete_account_transaction') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
          </div>
            <hr>
            @if (in_array('booking', $enabled_modules))
                <div class="row check_group">
                    <div class="col-md-1">
                      <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#restaurant-permissions">
                        <i class="fa fa-chevron-down"></i> @lang('restaurant.bookings')
                    </button>
                </div>
                <div id="restaurant-permissions" class="collapse check-group">
    
                        {{-- <h4>@lang('restaurant.bookings')</h4>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" class="check_all input-icheck"> {{ __('role.select_all') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[bookings_view]', 'crud_all_bookings', false, ['class' => 'input-icheck']) !!} {{ __('restaurant.add_edit_view_all_booking') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::radio('radio_option[bookings_view]', 'crud_own_bookings', false, ['class' => 'input-icheck']) !!} {{ __('restaurant.add_edit_view_own_booking') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
                <hr>
            @endif
            <div class="row">
                <div class="col-md-3">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#access_selling_price_groups-permissions">
                    <i class="fa fa-chevron-down"></i> @lang('lang_v1.access_selling_price_groups')
            </div>
            <div id="access_selling_price_groups-permissions" class="collapse check-group">

                    {{-- <h4>@lang('lang_v1.access_selling_price_groups')</h4>
                </div> --}}
                <div class="col-md-9">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('permissions[]', 'access_default_selling_price', true, ['class' => 'input-icheck']) !!} {{ __('lang_v1.default_selling_price') }}
                            </label>
                        </div>
                    </div>
                    @if (count($selling_price_groups) > 0)
                        @foreach ($selling_price_groups as $selling_price_group)
                            <div class="col-md-12">
                                <div class="checkbox">
                                    <label>
                                        {!! Form::checkbox('spg_permissions[]', 'selling_price_group.' . $selling_price_group->id, false, [
                                            'class' => 'input-icheck',
                                        ]) !!} {{ $selling_price_group->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
          </div>
            @if (in_array('tables', $enabled_modules))
                <div class="row">
                    <div class="col-md-3">
                        <h4>@lang('restaurant.restaurant')</h4>
                    </div>
                    <div class="col-md-9">
                        <div class="col-md-12">
                            <div class="checkbox">
                                <label>
                                    {!! Form::checkbox('permissions[]', 'access_tables', false, ['class' => 'input-icheck']) !!} {{ __('lang_v1.access_tables') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @include('role.partials.module_permissions')
            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary btn-big">@lang('messages.save')</button>
                </div>
            </div>

            {!! Form::close() !!}
        @endcomponent
    </section>
    <!-- /.content -->
@endsection

@section('css')
    <style>
        button.btn-link:hover {
            color: #1d1d1f;
            text-decoration: none;
            background-color: transparent;
        }

        h4 {
            margin-left: 0px;
        }


        .check-group {
            display: none;
        }

        .row {
            margin-top: 0px;
            margin-bottom: 0px;

        }

        /* .checkbox label, .radio label{
             margin-top: -13px;
             margin-left:60px;
    } */
    </style>

@endsection
