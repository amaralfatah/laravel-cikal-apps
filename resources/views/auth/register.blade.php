@extends('layouts.auth')

@section('content')

<div class="row">

    <h1 class="page-header text-center">{{ config('app.name', 'ultimatePOS') }}</h2>
    
    <div class="col-md-8 col-md-offset-2">
        
        <div class="box box-solid">
            <div class="box-header with-border">
                <h3 class="box-title text-center">Register and Get Started in minutes</h3>
            </div>

            {!! Form::open(['url' => {{ route('business.postRegister') }}]) !!}
            {!! Form::token(); !!}

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('name','Business Name:') !!}
                           
                                {!! Form::text('name', null, ['class' => 'form-control','placeholder' => 'Business name']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('start_date','Start Date:') !!}
                       
                            {!! Form::text('start_date', null, ['class' => 'form-control start-date-picker','placeholder' => 'Start Date', 'readonly']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('currency','Currency:') !!}
                        
                            {!! Form::select('currency', $currencies, '', ['class' => 'form-control','placeholder' => 'Select Currency']); !!}
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('country','Country:') !!}
                       
                            {!! Form::text('country', null, ['class' => 'form-control','placeholder' => 'Country']); !!}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('state','State:') !!}
                        
                            {!! Form::text('state', null, ['class' => 'form-control','placeholder' => 'State']); !!}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('city','City:') !!}
                       
                            {!! Form::text('city', null, ['class' => 'form-control','placeholder' => 'City']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('zip_code','Zip Code:') !!}
                        
                            {!! Form::text('zip_code', null, ['class' => 'form-control','placeholder' => 'Zip/Postal Code']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('landmark','Landmark:') !!}
                        
                            {!! Form::text('landmark', null, ['class' => 'form-control','placeholder' => 'Landmark']); !!}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <hr/>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('tax_label_1','Tax 1 Name:') !!}
                       
                            {!! Form::text('tax_label_1', null, ['class' => 'form-control','placeholder' => 'GST / VAT / Other']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('tax_number_1','Tax 1 No.:') !!}
                        
                            {!! Form::text('tax_number_1', null, ['class' => 'form-control',]); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('tax_label_2','Tax 2 Name:') !!}
                       
                            {!! Form::text('tax_label_2', null, ['class' => 'form-control','placeholder' => 'GST / VAT / Other']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('tax_number_2','Tax 2 No.:') !!}
                       
                            {!! Form::text('tax_number_2', null, ['class' => 'form-control',]); !!}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <hr/>
                    </div>

                    <!-- Owner Information -->
                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('surname','Surname:') !!}
                        
                            {!! Form::text('surname', null, ['class' => 'form-control','placeholder' => 'GST / VAT / Other']); !!}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('first_name','First Name:') !!}
                       
                            {!! Form::text('first_name', null, ['class' => 'form-control','placeholder' => 'Owner Name']); !!}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                        {!! Form::label('last_name','Last Name:') !!}
                       
                            {!! Form::text('last_name', null, ['class' => 'form-control','placeholder' => 'Owner Name']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('username','Username:') !!}
                       
                            {!! Form::text('username', null, ['class' => 'form-control','placeholder' => 'Username used for login']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('email','Email:') !!}
                        
                            {!! Form::text('email', null, ['class' => 'form-control','placeholder' => '']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('password','Password:') !!}
                        
                            {!! Form::password('password', ['class' => 'form-control','placeholder' => 'Login Password']); !!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                        {!! Form::label('confirm_password','Confirm Password:') !!}
                        
                            {!! Form::password('confirm_password', ['class' => 'form-control','placeholder' => 'Same as Login Password']); !!}
                        </div>
                    </div>

                </div>
                <!-- /.box-body -->
                
                <div class="box-footer">
                    <button type="button" class="btn btn-success pull-right">Register</button>
                </div>

            {!! Form::close() !!}
            
        </div>
          <!-- /.box -->
    </div>

</div>

@endsection