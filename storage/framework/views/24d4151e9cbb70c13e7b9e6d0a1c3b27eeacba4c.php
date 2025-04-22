<?php $__env->startSection('title'); ?>
 
 <?php echo e(__('Profile Register')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('meta-data'); ?>
<meta property="og:type" content="website"/>
<meta property="og:url" content="<?php echo e(__('message.System Name')); ?>"/>
<meta property="og:title" content="<?php echo e(__('message.System Name')); ?>"/>
<meta property="og:image" content="<?php echo e(asset('public/image_web/').'/'.$setting->favicon); ?>"/>
<meta property="og:image:width" content="250px"/>
<meta property="og:image:height" content="250px"/>
<meta property="og:site_name" content="<?php echo e(__('message.System Name')); ?>"/>
<meta property="og:description" content="<?php echo e(__('message.meta_description')); ?>"/>
<meta property="og:keyword" content="<?php echo e(__('message.Meta Keyword')); ?>"/>
<link rel="shortcut icon" href="<?php echo e(asset('public/image_web/').'/'.$setting->favicon); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="page-title-two">
    <div class="title-box centred bg-color-2">
        <div class="pattern-layer">
            <div class="pattern-1" style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-70.png')); ?>');"></div>
            <div class="pattern-2" style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-71.png')); ?>');"></div>
        </div>
        <div class="auto-container">
            <div class="title">
                <h1 id="aa"><?php echo e(__('message.Doctor Register')); ?></h1>
            </div>
        </div>
    </div>
    <div class="lower-content">
        <div class="auto-container">
            <ul class="bread-crumb clearfix">
                <li><a href="<?php echo e(url('/')); ?>"><?php echo e(__('message.Home')); ?></a></li>
                <li id="aa1"><?php echo e(__('message.Doctor Register')); ?></li>
            </ul>
        </div>
    </div>
</section>
<section class="registration-section bg-color-3">
    <div class="pattern">
        <div class="pattern-1" style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-85.png')); ?>');"></div>
        <div class="pattern-2" style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-86.png')); ?>');"></div>
    </div>
    <div class="auto-container">
        <div class="inner-box">
            <div class="content-box">
                <div class="title-box">
                    <h3 id="aa2"><?php echo e(__('message.Doctor Register')); ?></h3>
                    <a href="<?php echo e(url('profilelogin')); ?>"><?php echo e(__("message.Already a Profile?")); ?></a>
                </div>
                <div class="inner">
                    <?php if(Session::has('message')): ?>
                        <div class="col-sm-12">
                            <div class="alert  <?php echo e(Session::get('alert-class', 'alert-info')); ?> alert-dismissible fade show" role="alert">
                                <?php echo e(Session::get('message')); ?>

                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div id="registererror"></div>
                    <style>
                        .nav-pills .nav-item .nav-link.active {
                            background-color: #ff9136;
                            border-radius: 30px;
                        }
                        .button-container {
                            display: flex;
                            justify-content: space-around;
                            margin-top: 20px;
                        }
                        .button-container .btn {
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            justify-content: center;
                            width: 150px;
                            height: 150px;
                            font-size: 18px;
                            text-align: center;
                            padding: 20px;
                            border-radius: 15px;
                        }
                        .button-container .btn i {
                            font-size: 50px;
                            margin-bottom: 10px;
                        }
                        /* Estilos personalizados para la sección de carga de archivos */
                        .custom-file-input, 
                        .custom-file-label {
                            border: 2px solid #ff9136;
                            border-radius: 15px;
                            padding: 5px 10px;
                            height: 45px;
                            line-height: 1.5;
                        }
                    </style>
                    <div class="button-container">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#doctorModal">
                            <i class="fas fa-user-md"></i> <?php echo e(__('message.Doctors')); ?>

                        </button>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#pharmacyModal">
                            <i class="fas fa-prescription-bottle-alt"></i> <?php echo e(__('message.Pharmacy')); ?>

                        </button>
                    </div>

                    <!-- Doctor Register Modal -->
                    <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="doctorModalLabel"><?php echo e(__('message.Doctor Register')); ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="<?php echo e(url('postdoctorregister')); ?>" method="post" class="registration-form" enctype="multipart/form-data">
                                        <?php echo e(csrf_field()); ?>

                                        <!-- Campos del formulario -->
                                        <div id="doctor-step-1">
                                            <h4><?php echo e(__('message.Personal Info')); ?></h4>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Name')); ?></label>
                                                <input type="text" name="name" class="form-control" placeholder="<?php echo e(__('message.Your name')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Phone Number')); ?></label>
                                                <input type="text" name="phone" class="form-control" placeholder="<?php echo e(__('message.Enter Your Phone number')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Email')); ?></label>
                                                <input type="email" name="email" class="form-control" placeholder="<?php echo e(__('message.Your email')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Password')); ?></label>
                                                <input type="password" id="pwd" name="password" class="form-control" placeholder="<?php echo e(__('message.Enter password')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Confirm password')); ?></label>
                                                <input type="password" id="c_pwd" name="password_confirmation" class="form-control" placeholder="<?php echo e(__('message.Enter Confirm password')); ?>" required>
                                            </div>
                                            <button type="button" class="btn btn-primary btn-block" onclick="nextStep()">Siguiente</button>
                                        </div>

                                        <div id="doctor-step-2" style="display: none;">
    <div class="container">
        <h4 class="mb-4"><?php echo e(__('message.Medical Credentials')); ?></h4>
        <form>
            <div class="mb-3">
                <label for="university_title" class="form-label"><?php echo e(__('message.University Title')); ?></label>
                <div class="input-group">
                    <input type="file" name="university_title" class="form-control" id="university_title" required>
                    <label class="input-group-text" for="university_title"><?php echo e(__('message.Choose file')); ?></label>
                </div>
            </div>

            <div class="mb-3">
                <label for="medical_college_id" class="form-label"><?php echo e(__('message.Medical College ID')); ?></label>
                <div class="input-group">
                    <input type="file" name="medical_college_id" class="form-control" id="medical_college_id" required>
                    <label class="input-group-text" for="medical_college_id"><?php echo e(__('message.Choose file')); ?></label>
                </div>
            </div>

            <div class="mb-3">
                <label for="medical_college_reg" class="form-label"><?php echo e(__('message.Medical College Registration')); ?></label>
                <div class="input-group">
                    <input type="file" name="medical_college_reg" class="form-control" id="medical_college_reg" required>
                    <label class="input-group-text" for="medical_college_reg"><?php echo e(__('message.Choose file')); ?></label>
                </div>
            </div>

            <div class="mb-3">
                <label for="insai_reg" class="form-label"><?php echo e(__('message.INSAI Registration')); ?></label>
                <div class="input-group">
                    <input type="file" name="insai_reg" class="form-control" id="insai_reg">
                    <label class="input-group-text" for="insai_reg"><?php echo e(__('message.Choose file')); ?></label>
                </div>
            </div>

            <div class="mb-3">
                <label for="mpps_reg" class="form-label"><?php echo e(__('message.MPPS Registration')); ?></label>
                <div class="input-group">
                    <input type="file" name="mpps_reg" class="form-control" id="mpps_reg">
                    <label class="input-group-text" for="mpps_reg"><?php echo e(__('message.Choose file')); ?></label>
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="home_consultations" value="1" class="form-check-input" id="home_consultations">
                <label class="form-check-label" for="home_consultations"><?php echo e(__('message.Availability for Home Consultations')); ?></label>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="terms" required class="form-check-input" id="terms">
                <label class="form-check-label" for="terms">
                    <?php echo e(__('message.I accept')); ?> <a href="<?php echo e(url('/')); ?>"><?php echo e(__('message.terms')); ?></a> <?php echo e(__('message.and')); ?> <a href="<?php echo e(url('/')); ?>"><?php echo e(__('message.conditions')); ?></a> <?php echo e(__('message.and general policy')); ?>

                </label>
            </div>

            <div class="d-grid gap-2">
                <button type="button" class="btn btn-secondary" onclick="prevStep()">Atrás</button>
                <button type="submit" class="btn btn-success"><?php echo e(__('message.Register Now')); ?></button>
            </div>
        </form>
    </div>
</div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pharmacy Register Modal -->
                    <div class="modal fade" id="pharmacyModal" tabindex="-1" role="dialog" aria-labelledby="pharmacyModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="pharmacyModalLabel"><?php echo e(__('message.Pharmacy Register')); ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="<?php echo e(url('postpharmacyregister')); ?>" method="post" class="registration-form" enctype="multipart/form-data">
                                        <?php echo e(csrf_field()); ?>

                                        <!-- Campos del formulario -->
                                        <div id="pharmacy-step-1">
                                            <h4><?php echo e(__('message.Personal Info')); ?></h4>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Name')); ?></label>
                                                <input type="text" name="name" class="form-control" placeholder="<?php echo e(__('message.Your name')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Phone Number')); ?></label>
                                                <input type="text" name="phone" class="form-control" placeholder="<?php echo e(__('message.Enter Your Phone number')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Email')); ?></label>
                                                <input type="email" name="email" class="form-control" placeholder="<?php echo e(__('message.Your email')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Password')); ?></label>
                                                <input type="password" id="pwd1" name="password" class="form-control" placeholder="<?php echo e(__('message.Enter password')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Confirm password')); ?></label>
                                                <input type="password" id="c_pwd1" name="password_confirmation" class="form-control" placeholder="<?php echo e(__('message.Enter Confirm password')); ?>" required>
                                            </div>
                                            <button type="button" class="btn btn-primary btn-block" onclick="nextStepPharmacy()">Siguiente</button>
                                        </div>

                                        <div id="pharmacy-step-2" style="display: none;">
                                            <h4><?php echo e(__('message.Commerce Info')); ?></h4>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Commerce Name')); ?></label>
                                                <input type="text" name="commerce_name" class="form-control" placeholder="<?php echo e(__('message.Commerce Name')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Commerce Description')); ?></label>
                                                <textarea name="commerce_description" class="form-control" placeholder="<?php echo e(__('message.Commerce Description')); ?>" required></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Services Offered')); ?></label>
                                                <textarea name="services_offered" class="form-control" placeholder="<?php echo e(__('message.Services Offered')); ?>" required></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Products Types')); ?></label>
                                                <textarea name="products_types" class="form-control" placeholder="<?php echo e(__('message.Products Types')); ?>" required></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Attention Hours')); ?></label>
                                                <input type="text" name="attention_hours" class="form-control" placeholder="<?php echo e(__('message.Attention Hours')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Location')); ?></label>
                                                <input type="text" name="location" class="form-control" placeholder="<?php echo e(__('message.Location')); ?>" required>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <button type="button" class="btn btn-secondary" onclick="prevStepPharmacy()">Atrás</button>
                                                <button type="submit" class="btn btn-success"><?php echo e(__('message.Register Now')); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text"><span><?php echo e(__('message.or')); ?></span></div>

                    <div class="login-now"><p><?php echo e(__('message.Already have an account')); ?> <a href="<?php echo e(url('profilelogin')); ?>"><?php echo e(__('message.Login Now')); ?></a></p></div>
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
                            <h3><?php echo e(__('message.Emergency call')); ?></h3>
                            <div class="support-box">
                                <div class="icon-box"><i class="fas fa-phone"></i></div>
                                <span><?php echo e(__('message.Telephone')); ?></span>
                                <h3><a href="tel:<?php echo e($setting->phone); ?>"><?php echo e($setting->phone); ?></a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 right-column">
                    <div class="content_block_4">
                        <div class="content-box">
                            <h3><?php echo e(__('message.Sign up for Newsletter today')); ?></h3>
                            <form action="#" method="post" class="subscribe-form">
                                <div class="form-group">
                                    <input type="email" name="email" id="emailnews" placeholder="<?php echo e(__('message.Your email')); ?>" required="">
                                    <button type="button" onclick="addnewsletter()" class="theme-btn-one"><?php echo e(__('message.Submit now')); ?><i class="icon-Arrow-Right"></i></button>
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
        $('#aa').text(clickedText + ' <?php echo e(__("message.Register Now")); ?>');
        $('#aa1').text(clickedText + ' <?php echo e(__("message.Register Now")); ?>');
        $('#aa2').text(clickedText + ' <?php echo e(__("message.Register Now")); ?>');
    }
    document.getElementById("pills-home-tab").addEventListener("click", handleClick);
    document.getElementById("pills-profile-tab").addEventListener("click", handleClick);

    function checkbothpassword(value){
        var pwd=$("#pwd").val();
        if(pwd!=value){
            var txt=$("#pwdmatch").val();
            $("#cpwd_error").html(txt);
            $("#cpwd").val("");
        }
    }

    function checkbothpassword1(value){
        var pwd=$("#pwd1").val();
        if(pwd!=value){
            var txt=$("#pwdmatch").val();
            $("#cpwd_error1").html(txt);
            $("#cpwd1").val("");
        }
    }

    function nextStep() {
        // Obtener los valores de los campos
        var name = document.querySelector('input[name="name"]').value;
        var phone = document.querySelector('input[name="phone"]').value;
        var email = document.querySelector('input[name="email"]').value;
        var password = document.getElementById("pwd").value;
        var confirmPassword = document.getElementById("c_pwd").value;

        // Validar que las contraseñas coincidan
        if (password !== confirmPassword) {
            alert("Las contraseñas no coinciden");
            return;
        }

        // Ocultar el primer paso y mostrar el segundo paso
        document.getElementById("doctor-step-1").style.display = "none";
        document.getElementById("doctor-step-2").style.display = "block";
    }

    function prevStep() {
        // Ocultar el segundo paso y mostrar el primer paso
        document.getElementById("doctor-step-2").style.display = "none";
        document.getElementById("doctor-step-1").style.display = "block";
    }

    function nextStepPharmacy() {
        // Obtener los valores de los campos
        var name = document.querySelector('input[name="name"]').value;
        var phone = document.querySelector('input[name="phone"]').value;
        var email = document.querySelector('input[name="email"]').value;
        var password = document.getElementById("pwd1").value;
        var confirmPassword = document.getElementById("c_pwd1").value;

        // Validar que las contraseñas coincidan
        if (password !== confirmPassword) {
            alert("Las contraseñas no coinciden");
            return;
        }

        // Ocultar el primer paso y mostrar el segundo paso
        document.getElementById("pharmacy-step-1").style.display = "none";
        document.getElementById("pharmacy-step-2").style.display = "block";
    }

    function prevStepPharmacy() {
        // Ocultar el segundo paso y mostrar el primer paso
        document.getElementById("pharmacy-step-2").style.display = "none";
        document.getElementById("pharmacy-step-1").style.display = "block";
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/olesocia/doctor1.aiban.com.mx/resources/views/user/doctor/register.blade.php ENDPATH**/ ?>