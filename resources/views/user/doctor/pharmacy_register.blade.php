@extends('user.layout')
@section('title')
    {{ __('Pharmacy Register') }}
@stop
@section('meta-data')
<meta property="og:type" content="website"/>
<meta property="og:url" content="{{ __('message.System Name') }}"/>
<meta property="og:title" content="{{ __('message.System Name') }}"/>
<meta property="og:image" content="{{ asset('public/image_web/').'/'.$setting->favicon }}"/>
<meta property="og:image:width" content="250px"/>
<meta property="og:image:height" content="250px"/>
<meta property="og:site_name" content="{{ __('message.System Name') }}"/>
<meta property="og:description" content="{{ __('message.meta_description') }}"/>
<meta property="og:keyword" content="{{ __('message.Meta Keyword') }}"/>
<link rel="shortcut icon" href="{{ asset('public/image_web/').'/'.$setting->favicon }}">
<meta name="viewport" content="width=device-width, initial-scale=1">
@stop
@section('content')
<section class="page-title-two">
    <div class="title-box centred bg-color-2">
        <div class="auto-container">
            <div class="title">
                <h1 id="aa">{{ __('message.Pharmacy Register') }}</h1>
            </div>
        </div>
    </div>
    <div class="lower-content">
        <div class="auto-container">
            <ul class="bread-crumb clearfix">
                <li><a href="{{ url('/') }}">{{ __('message.Home') }}</a></li>
                <li id="aa1">{{ __('message.Pharmacy Register') }}</li>
            </ul>
        </div>
    </div>
</section>

<section class="registration-section bg-color-3">
    <div class="auto-container">
        <div class="inner-box">
            <div class="content-box">
                <div class="title-box">
                    <h3 id="aa2">{{ __('message.Pharmacy Register') }}</h3>
                    <a href="{{ url('profilelogin') }}">{{ __("message.Already a Profile?") }}</a>
                </div>
                <div class="inner">
                    <form id="pharmacyRegisterForm" action="{{ url('postpharmacyregister') }}" method="post" class="registration-form">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label>{{ __('message.Name') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('message.Your name') }}" required>
                        </div>
                        <div class="form-group">
                            <label>{{ __('message.Phone Number') }}</label>
                            <input type="text" name="phone" class="form-control" placeholder="{{ __('message.Enter Your Phone number') }}" required>
                        </div>
                        <div class="form-group">
                            <label>{{ __('message.Email') }}</label>
                            <input type="email" name="email" class="form-control" placeholder="{{ __('message.Your email') }}" required>
                        </div>
                        <div class="form-group">
                            <label>{{ __('message.Password') }}</label>
                            <input type="password" name="password" class="form-control" placeholder="{{ __('message.Enter password') }}" required>
                        </div>
                        <div class="form-group">
                            <label>{{ __('message.Confirm password') }}</label>
                            <input type="password" name="cpassword" class="form-control" placeholder="{{ __('message.Enter Confirm password') }}" required>
                            <span id="cpwd_error" style="color: red"></span>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('message.Register Now') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@stop