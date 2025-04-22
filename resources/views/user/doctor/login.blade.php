@extends('user.layout')
@section('title')
    {{ __('message.Profile Login') }}
@stop
@section('meta-data')
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ __('message.System Name') }}" />
    <meta property="og:title" content="{{ __('message.System Name') }}" />
    <meta property="og:image" content="{{ asset('public/image_web/') . '/' . $setting->favicon }}" />
    <meta property="og:image:width" content="250px" />
    <meta property="og:image:height" content="250px" />
    <meta property="og:site_name" content="{{ __('message.System Name') }}" />
    <meta property="og:description" content="{{ __('message.meta_description') }}" />
    <meta property="og:keyword" content="{{ __('message.Meta Keyword') }}" />
    <link rel="shortcut icon" href="{{ asset('public/image_web/') . '/' . $setting->favicon }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
@stop
@section('content')
    <section class="page-title-two">
        <div class="title-box centred bg-color-2">
            <div class="pattern-layer">
                <div class="pattern-1"
                    style="background-image: url('{{ asset('public/front_pro/assets/images/shape/shape-70.png') }}');">
                </div>
                <div class="pattern-2"
                    style="background-image: url('{{ asset('public/front_pro/assets/images/shape/shape-71.png') }}');">
                </div>
            </div>
            <div class="auto-container">
                <div class="title">
                    <h1 id="aa">{{ __('message.Doctor Login') }}</h1>
                </div>
            </div>
        </div>
        <div class="lower-content">
            <div class="auto-container">
                <ul class="bread-crumb clearfix">
                    <li><a href="{{ url('/') }}">{{ __('message.Home') }}</a></li>
                    <li id="aa1">{{ __('message.Doctor Login') }}</li>
                </ul>
            </div>
        </div>
    </section>
    <section class="registration-section bg-color-3">
        <div class="pattern">
            <div class="pattern-1"
                style="background-image: url('{{ asset('public/front_pro/assets/images/shape/shape-85.png') }}');"></div>
            <div class="pattern-2"
                style="background-image: url('{{ asset('public/front_pro/assets/images/shape/shape-86.png') }}');"></div>
        </div>
        <div class="auto-container">
            <div class="inner-box">
                <div class="content-box">
                    <div class="title-box">
                        <h3 id="aa2">{{ __('message.Doctor Login') }}</h3>
                        <a href="{{ url('doctorregister') }}">{{ __('message.Profile Register') }}</a>
                    </div>
                    <div class="inner">
                        @if (Session::has('message'))
                            <div class="col-sm-12">
                                <div class="alert  {{ Session::get('alert-class', 'alert-info') }} alert-dismissible fade show"
                                    role="alert">
                                    {{ Session::get('message') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        <div id="error"></div>
                            <style>
                                .nav-pills .nav-item .nav-link.active {
                                    background-color:#ff9136;
                                    border-radius: 30px;
                                }
                            </style>
                        <div class="button-container">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#doctorModal">
                                <i class="fas fa-user-md"></i> {{ __('message.Doctors') }}
                            </button>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#pharmacyModal">
                                <i class="fas fa-prescription-bottle-alt"></i> {{ __('message.Pharmacy') }}
                            </button>
                        </div>

                        <!-- Doctor Login Modal -->
                        <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="doctorModalLabel">{{ __('message.Doctor Login') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ url('postlogindoctor') }}" method="post" class="registration-form">
                                            {{ csrf_field() }}
                                            <div class="form-group">
                                                <label>{{ __('message.Email') }}</label>
                                                <input type="email" name="email" class="form-control" placeholder="{{ __('message.Your email') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('message.Password') }}</label>
                                                <input type="password" name="password" class="form-control" placeholder="{{ __('message.Enter password') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-check-box">
                                                    <label class="custom-control material-checkbox">
                                                        <input type="checkbox" class="material-control-input" name="rem_me" value="1">
                                                        <span class="material-control-indicator"></span>
                                                        <span class="description">{{ __('message.Remember me') }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary">{{ __('message.Login') }}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pharmacy Login Modal -->
                        <div class="modal fade" id="pharmacyModal" tabindex="-1" role="dialog" aria-labelledby="pharmacyModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pharmacyModalLabel">{{ __('message.Pharmacy Login') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ url('tradelogin') }}" method="post" class="registration-form">
                                            {{ csrf_field() }}
                                            <div class="form-group">
                                                <label>{{ __('message.Email') }}</label>
                                                <input type="email" name="email" class="form-control" placeholder="{{ __('message.Your email') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('message.Password') }}</label>
                                                <input type="password" name="password" class="form-control" placeholder="{{ __('message.Enter password') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-check-box">
                                                    <label class="custom-control material-checkbox">
                                                        <input type="checkbox" class="material-control-input" name="rem_me" value="1">
                                                        <span class="material-control-indicator"></span>
                                                        <span class="description">{{ __('message.Remember me') }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary">{{ __('message.Login') }}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text"><span>{{ __('message.or') }}</span></div>

                        <div class="login-now">
                            <p>{{ __("message.Don't Remember Password") }} <a href="{{ url('forgotpassword') }}">{{ __('message.Forgot Password') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="agent-section" style="background: aliceblue;">
        <div class="auto-container">
            <div class="inner-container bg-color-2">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 left-column">
                        <div class="content_block_3">
                            <div class="content-box">
                                <h3>{{ __('message.Emergency call') }}</h3>
                                <div class="support-box">
                                    <div class="icon-box"><i class="fas fa-phone"></i></div>
                                    <span>{{ __('message.Telephone') }}</span>
                                    <h3><a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 right-column">
                        <div class="content_block_4">
                            <div class="content-box">
                                <h3>{{ __('message.Sign up for Newsletter today') }}</h3>
                                <form action="#" method="post" class="subscribe-form">
                                    <div class="form-group">
                                        <input type="email" name="email" id="emailnews" placeholder="{{ __('message.Your email') }}" required="">
                                        <button type="button" onclick="addnewsletter()" class="theme-btn-one">{{ __('message.Submit now') }}<i class="icon-Arrow-Right"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function handleClick(event) {
            // Prevent the default action of the link
            event.preventDefault();

            // Get the text content of the clicked link
            var clickedText = event.target.textContent;

            // Log the text content
            console.log(clickedText);
            $('#aa').text(clickedText + '{{ __("message.Login") }}');
            $('#aa1').text(clickedText + '{{ __("message.Login") }}');
            $('#aa2').text(clickedText + '{{ __("message.Login") }}');
        }
        document.getElementById("pills-home-tab").addEventListener("click", handleClick);
        document.getElementById("pills-profile-tab").addEventListener("click", handleClick);
    </script>
@stop
@section('footer')
@stop