<?php $__env->startSection('title'); ?>
    <?php echo e(__('message.Profile Login')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('meta-data'); ?>
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo e(__('message.System Name')); ?>" />
    <meta property="og:title" content="<?php echo e(__('message.System Name')); ?>" />
    <meta property="og:image" content="<?php echo e(asset('public/image_web/') . '/' . $setting->favicon); ?>" />
    <meta property="og:image:width" content="250px" />
    <meta property="og:image:height" content="250px" />
    <meta property="og:site_name" content="<?php echo e(__('message.System Name')); ?>" />
    <meta property="og:description" content="<?php echo e(__('message.meta_description')); ?>" />
    <meta property="og:keyword" content="<?php echo e(__('message.Meta Keyword')); ?>" />
    <link rel="shortcut icon" href="<?php echo e(asset('public/image_web/') . '/' . $setting->favicon); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-title-two">
        <div class="title-box centred bg-color-2">
            <div class="pattern-layer">
                <div class="pattern-1"
                    style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-70.png')); ?>');">
                </div>
                <div class="pattern-2"
                    style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-71.png')); ?>');">
                </div>
            </div>
            <div class="auto-container">
                <div class="title">
                    <h1 id="aa"><?php echo e(__('message.Doctor Login')); ?></h1>
                </div>
            </div>
        </div>
        <div class="lower-content">
            <div class="auto-container">
                <ul class="bread-crumb clearfix">
                    <li><a href="<?php echo e(url('/')); ?>"><?php echo e(__('message.Home')); ?></a></li>
                    <li id="aa1"><?php echo e(__('message.Doctor Login')); ?></li>
                </ul>
            </div>
        </div>
    </section>
    <section class="registration-section bg-color-3">
        <div class="pattern">
            <div class="pattern-1"
                style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-85.png')); ?>');"></div>
            <div class="pattern-2"
                style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-86.png')); ?>');"></div>
        </div>
        <div class="auto-container">
            <div class="inner-box">
                <div class="content-box">
                    <div class="title-box">
                        <h3 id="aa2"><?php echo e(__('message.Doctor Login')); ?></h3>
                        <a href="<?php echo e(url('doctorregister')); ?>"><?php echo e(__('message.Profile Register')); ?></a>
                    </div>
                    <div class="inner">
                        <?php if(Session::has('message')): ?>
                            <div class="col-sm-12">
                                <div class="alert  <?php echo e(Session::get('alert-class', 'alert-info')); ?> alert-dismissible fade show"
                                    role="alert">
                                    <?php echo e(Session::get('message')); ?>

                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div id="error"></div>
                            <style>
                                .nav-pills .nav-item .nav-link.active {
                                    background-color:#ff9136;
                                    border-radius: 30px;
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

                        <!-- Doctor Login Modal -->
                        <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="doctorModalLabel"><?php echo e(__('message.Doctor Login')); ?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?php echo e(url('postlogindoctor')); ?>" method="post" class="registration-form">
                                            <?php echo e(csrf_field()); ?>

                                            <div class="form-group">
                                                <label><?php echo e(__('message.Email')); ?></label>
                                                <input type="email" name="email" class="form-control" placeholder="<?php echo e(__('message.Your email')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Password')); ?></label>
                                                <input type="password" name="password" class="form-control" placeholder="<?php echo e(__('message.Enter password')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-check-box">
                                                    <label class="custom-control material-checkbox">
                                                        <input type="checkbox" class="material-control-input" name="rem_me" value="1">
                                                        <span class="material-control-indicator"></span>
                                                        <span class="description"><?php echo e(__('message.Remember me')); ?></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary"><?php echo e(__('message.Login')); ?></button>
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
                                        <h5 class="modal-title" id="pharmacyModalLabel"><?php echo e(__('message.Pharmacy Login')); ?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?php echo e(url('pharmacylogin')); ?>" method="post" class="registration-form">
                                            <?php echo e(csrf_field()); ?>

                                            <div class="form-group">
                                                <label><?php echo e(__('message.Email')); ?></label>
                                                <input type="email" name="email" class="form-control" placeholder="<?php echo e(__('message.Your email')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('message.Password')); ?></label>
                                                <input type="password" name="password" class="form-control" placeholder="<?php echo e(__('message.Enter password')); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-check-box">
                                                    <label class="custom-control material-checkbox">
                                                        <input type="checkbox" class="material-control-input" name="rem_me" value="1">
                                                        <span class="material-control-indicator"></span>
                                                        <span class="description"><?php echo e(__('message.Remember me')); ?></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary"><?php echo e(__('message.Login')); ?></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text"><span><?php echo e(__('message.or')); ?></span></div>

                        <div class="login-now">
                            <p><?php echo e(__("message.Don't Remember Password")); ?> <a href="<?php echo e(url('forgotpassword')); ?>"><?php echo e(__('message.Forgot Password')); ?></a></p>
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
            $('#aa').text(clickedText + '<?php echo e(__("message.Login")); ?>');
            $('#aa1').text(clickedText + '<?php echo e(__("message.Login")); ?>');
            $('#aa2').text(clickedText + '<?php echo e(__("message.Login")); ?>');
        }
        document.getElementById("pills-home-tab").addEventListener("click", handleClick);
        document.getElementById("pills-profile-tab").addEventListener("click", handleClick);
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('footer'); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/olesocia/doctor1.aiban.com.mx/resources/views/user/doctor/login.blade.php ENDPATH**/ ?>