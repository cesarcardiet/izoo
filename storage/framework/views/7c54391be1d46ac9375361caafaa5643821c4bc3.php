<?php $__env->startSection('title'); ?>
    <?php echo e(__('message.purchase plan')); ?>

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
    <section class="page-title centred bg-color-1">
        <div class="pattern-layer">
            <div class="pattern-1" style="background-image: url(assets/images/shape/shape-70.png);"></div>
            <div class="pattern-2" style="background-image: url(assets/images/shape/shape-71.png);"></div>
        </div>
        <div class="auto-container">
            <div class="content-box">
                <div class="title">
                    <h1><?php echo e(__('message.purchase plan')); ?></h1>
                </div>
                <ul class="bread-crumb clearfix">
                    <li><a href="<?php echo e(url('/')); ?>"><?php echo e(__('message.Home')); ?></a></li>
                    <li><?php echo e(__('message.purchase plan')); ?></li>
                </ul>
            </div>
        </div>
    </section>
    <style>
        ul.features {
            list-style-type: none;
            text-align: left;
            margin-left: 10px;

            li {
                margin: 8px;

                .fas {
                    margin-right: 4px;
                }

                .fa-check-circle {
                    color: #f7c196;
                }

                .fa-times-circle {
                    color: #eb4d4b;
                }
            }
        }

        .custom-check-box {
            border: 1px solid #e5e7ec;
            margin-bottom: 10px;
            padding: 5px;
            padding-left: 20px;
            padding-top: 10px;
            border-radius: 10px;
        }

        .custom-check-box .custom-control.material-checkbox .material-control-indicator {
            background: #e5e7ec;
            width: 15px;
            height: 15px;
            top: 7px;
        }
        /* From Uiverse.io by abrahamcalsin */ 
.plan-card {
  background:rgb(250, 250, 250);
  width: 45rem;
  padding-left: 2rem;
  padding-right: 2rem;
  padding-top: 10px;
  padding-bottom: 20px;
  border-radius: 10px;
  border-bottom: 4px solid #000446;
  box-shadow: 0 6px 30px rgba(207, 212, 222, 0.3);
  font-family: "Poppins", sans-serif;
  margin-left: 6%
}

.plan-card h2 {
  margin-bottom: 15px;
  font-size: 27px;
  font-weight: 600;
}

.plan-card h2 span {
  display: block;
  margin-top: -4px;
  color:rgb(0, 0, 0);
  font-size: 12px;
  font-weight: 400;
}

.etiquet-price {
  margin-top: 2%;
  position: relative;
  background: #ff9136;
  width: 43.70rem;
  margin-left: -0.65rem;
  padding: .2rem 1.2rem;
  border-radius: 5px 0 0 5px;
}

.etiquet-price p {
  margin: 0;
  padding-top: .4rem;
  display: flex;
  font-size: 1.9rem;
  font-weight: 500;
}

.etiquet-price p:before {
  content: "";
  margin-right: 5px;
  font-size: 15px;
  font-weight: 300;
}

.etiquet-price p:after {
  content: "";
  margin-left: 5px;
  font-size: 15px;
  font-weight: 300;
}

.etiquet-price div {
  position: absolute;
  bottom: -23px;
  right: 0px;
  width: 0;
  height: 0;
  border-top: 13px solid #c58102;
  border-bottom: 10px solid transparent;
  border-right: 13px solid transparent;
  z-index: -6;
}

.benefits-list {
  margin-top: 16px;
}

.benefits-list ul {
  padding: 0;
  font-size: 14px;
}

.benefits-list ul li {
  color:rgb(0, 0, 0);
  list-style: none;
  margin-bottom: .2rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}

.benefits-list ul li svg {
  width: .9rem;
  fill: currentColor;
}

.benefits-list ul li span {
  font-weight: 300;
}

.button-get-plan {
  display: flex;
  justify-content: center;
  margin-top: 1.2rem;
}

.button-get-plan a {
  display: flex;
  justify-content: center;
  align-items: center;
  background: #ff9136;
  color: #fff;
  padding: 10px 15px;
  border-radius: 5px;
  text-decoration: none;
  font-size: .8rem;
  letter-spacing: .05rem;
  font-weight: 500;
  transition: all 0.3s ease;
}

.button-get-plan a:hover {
  transform: translateY(-3%);
  box-shadow: 0 3px 10px rgba(207, 212, 222, 0.9);
}

.button-get-plan .svg-rocket {
  margin-right: 10px;
  width: .9rem;
  fill: currentColor;
}
    </style>
    <section class="category-section bg-color-3 centred">
        <div class="pattern-layer">
            <div class="pattern-1"
                style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-47.png')); ?>');"></div>
            <div class="pattern-2"
                style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-48.png')); ?>');"></div>
        </div>
        <div class="auto-container">
            
           <?php if(Session::has('message')): ?>
           <div class="col-sm-12">
               <div class="alert  <?php echo e(Session::get('alert-class', 'alert-info')); ?> alert-dismissible fade show"
                   role="alert">
                   <?php echo e(Session::get('message')); ?>

                   <button type="button" class="close" data-dismiss="alert"
                       aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                   </button>
               </div>
           </div>
       <?php endif; ?>
            <div class="row clearfix">
                <?php $currency = explode("-", $setting->currency);?>
                <?php $__currentLoopData = $subscription; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-6 category-block">
                        <div class="category-block-one wow fadeInUp animated animated animated" data-wow-delay="00ms"
                            data-wow-duration="1500ms"
                            style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                            <div class="inner-box">
                                <div class="pattern">
                                    <div class="pattern-1"
                                        style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-45.png')); ?>');">
                                    </div>
                                    <div class="pattern-2"
                                        style="background-image: url('<?php echo e(asset('public/front_pro/assets/images/shape/shape-46.png')); ?>');">
                                    </div>
                                </div>
                                <h3> <?php echo e($currency[1]); ?> <?php echo e($subscription->price); ?>/<?php echo e($subscription->month); ?> <?php echo e(__('message.month')); ?></h3>
                                <ul class="features">
                                    <li><i class="fas fa-check-circle"></i> <?php echo e(__('message.sub_plan_test_1')); ?></li>
                                    <li><i class="fas fa-check-circle"></i> <?php echo e(__('message.sub_plan_test_2')); ?></li>
                                    <li><i class="fas fa-check-circle"></i> <?php echo e(__('message.sub_plan_test_3')); ?></li>
                                </ul>
                                <div class="link"><a href="#" data-toggle="modal" data-target="#add_plan"
                                        onclick="get_plan_id(<?php echo e($subscription->id); ?>,<?php echo e($subscription->price); ?>)">
                                        <?php if($setting->is_rtl == '1'): ?>
                                            <i class="icon-Arrow-Left"></i>
                                        <?php else: ?>
                                            <i class="icon-Arrow-Right"></i>
                                        <?php endif; ?>

                                    </a></div>
                                <div class="btn-box"><a href="#" data-toggle="modal" data-target="#add_plan"
                                        onclick="get_plan_id(<?php echo e($subscription->id); ?>,<?php echo e($subscription->price); ?>,<?php echo e($subscription->month); ?>)"
                                        class="theme-btn-one"><?php echo e(__('message.purchase plan')); ?><i class="icon-Arrow-Right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <div class="modal fade" id="add_plan" tabindex="-1" aria-labelledby="exampleModalgridLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title text-center" id="exampleModalgridLabel">
                    <?php echo e(__('message.purchase plan')); ?>

                </h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mx-1">
                    <div class="col-6">
                        <h5><?php echo e($doctor_id->name); ?></h5>
                    </div>
                    <div class="col-6">
                        <h5><?php echo e(__('message.Plan Details')); ?> :</h5>
                        <p><b><?php echo e($currency[1]); ?> </b><b id="pland"></b></p>
                    </div>
                </div>

                <div class="row">
                    <div class="choose-service">
                        <div class="row m-3">
                            <div class="col-12 my-2">
                                <h5><?php echo e(__('message.Select payment Type')); ?></h5>
                            </div>
                            <div class="col-md-6">
                                <div class="custom-check-box">
                                    <div class="custom-controls-stacked">
                                        <label class="custom-control material-checkbox">
                                            <input type="radio" class="material-control-input" name="payment_type"
                                                id="payment_type_stripe" value="2" onchange="changeform(this.value)">
                                            <span class="material-control-indicator"></span>
                                            <span class="description"><?php echo e(__('message.R4')); ?></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario dinámico -->
                        <div id="beneficiary-form" style="display: none;">
                            <div class="plan-card">
                                <div class="d-flex justify-content-between">
                                    <h2>Datos de Transferencia</h2>
                                    <p id="tasa_bcv"></p>
                                </div>

                                <span class="text-center">Validador de Pago</span>
                                
                                <div class="etiquet-price">
                                    <p style="color: #fff" id="price_display" > </p>
                                    <div></div>
                                </div>
                                <div class="benefits-list">
                                    <ul>
                                        <li>
                                            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M243.8 339.8C232.9 350.7 215.1 350.7 204.2 339.8L140.2 275.8C129.3 264.9 129.3 247.1 140.2 236.2C151.1 225.3 168.9 225.3 179.8 236.2L224 280.4L332.2 172.2C343.1 161.3 360.9 161.3 371.8 172.2C382.7 183.1 382.7 200.9 371.8 211.8L243.8 339.8zM512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256zM256 48C141.1 48 48 141.1 48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48z"></path>
                                            </svg>
                                            <span>0169-0001-08-1001578641</span>
                                        </li>
                                        <li>
                                            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M243.8 339.8C232.9 350.7 215.1 350.7 204.2 339.8L140.2 275.8C129.3 264.9 129.3 247.1 140.2 236.2C151.1 225.3 168.9 225.3 179.8 236.2L224 280.4L332.2 172.2C343.1 161.3 360.9 161.3 371.8 172.2C382.7 183.1 382.7 200.9 371.8 211.8L243.8 339.8zM512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256zM256 48C141.1 48 48 141.1 48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48z"></path>
                                            </svg>
                                            <span>J-506684756</span>
                                        </li>
                                        <li>
                                            <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M243.8 339.8C232.9 350.7 215.1 350.7 204.2 339.8L140.2 275.8C129.3 264.9 129.3 247.1 140.2 236.2C151.1 225.3 168.9 225.3 179.8 236.2L224 280.4L332.2 172.2C343.1 161.3 360.9 161.3 371.8 172.2C382.7 183.1 382.7 200.9 371.8 211.8L243.8 339.8zM512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256zM256 48C141.1 48 48 141.1 48 256C48 370.9 141.1 464 256 464C370.9 464 464 370.9 464 256C464 141.1 370.9 48 256 48z"></path>
                                            </svg>
                                            <span>R4 Banco</span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Aquí aparece el formulario de teléfono y referencia -->
                                <div class="row mt-3 px-3" id="form-fields" style="display: none;">
                                    <div class="col-md-12">
                                        <label for="telefonoDestino">Teléfono del Beneficiario</label>
                                        <input type="text" id="telefonoDestino" name="telefonoDestino" class="form-control" placeholder="04141234567" maxlength="11">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="referencia">Referencia</label>
                                        <input type="text" id="referencia" name="referencia" class="form-control">
                                    </div>
                                    <div class="col-md-4 mx-auto py-4">
                                        <div class="text-center">
                                            <?php if(Session::has('user_id')): ?>
                                                <button class="theme-btn-one centred" type="button" id="show_book" onclick="bookshow()">
                                                    <?php echo e(__('message.Pay')); ?> <i class="icon-Arrow-Right"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="theme-btn-one" onclick="pleaselogin()" id="show_book">
                                                    <?php echo e(__('message.Pay')); ?> <i class="icon-Arrow-Right"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="button-get-plan mt-4" id="validate-button">
                                    <a href="#">
                                        <span>Validar Datos</span>
                                    </a>
                                </div>
                            </div>

                            <!-- <div class="row mt-2">
                                <div class="col-md-6">
                                    <label for="banco">Banco del Beneficiario</label>
                                    <select id="banco" name="banco" class="form-control">
                                        <option value="0102">Banco de Venezuela</option>
                                        <option value="0104">Banco Venezolano de Crédito</option>
                                        <option value="0105">Banco Mercantil</option>
                                        <option value="0108">Banco Provincial</option>
                                        <option value="0114">Bancaribe</option>
                                        <option value="0128">Banco Caroní</option>
                                        <option value="0134">Banesco</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="monto">Monto</label>
                                    <input type="text" id="monto" name="monto" class="form-control" placeholder="1000.00">
                                </div>
                            </div> -->
                        </div>



                        <!-- Métodos de pago -->
                        <div id="braintree_div" style="display:none;">
                            <form action="<?php echo e(url('doctor_add_plan')); ?>" method="post" id="payment-form">
                                <?php echo e(csrf_field()); ?>

                                <input type="hidden" name="doctor_id" id="doctor_id" value="<?php echo e($doctor_id->id); ?>">
                                <input type="hidden" name="payment_type" value="braintree">
                                <input type="hidden" name="plan_id" id="plan_id_braintree" value="">
                                <input type="hidden" name="amount" id="plan_price_braintree" value="">
                                <div class="btn-box">
                                    <button class="theme-btn-one" type="submit"><?php echo e(__('message.Pay')); ?><i class="icon-Arrow-Right"></i></button>
                                </div>
                            </form>
                        </div>

                        <div id="stripe_div" style="display:none;">
                            <button class="theme-btn-one" type="submit" onclick="stripe()">
                                <?php echo e(__('message.Pay')); ?> <i class="icon-Arrow-Right"></i>
                            </button>
                        </div>

                        <div id="rave_div" style="display:none;">
                            <form action="<?php echo e(url('doctor_add_plan')); ?>" method="post" id="payment-form">
                                <?php echo e(csrf_field()); ?>

                                <input type="hidden" name="doctor_id" id="doctor_id" value="<?php echo e($doctor_id->id); ?>">
                                <input type="hidden" name="payment_type" value="Flutterwave">
                                <input type="hidden" name="plan_id" id="plan_id_rave" value="">
                                <input type="hidden" name="amount" id="plan_price_rave" value="">
                                <div class="btn-box">
                                    <button class="theme-btn-one" type="submit"><?php echo e(__('message.Pay')); ?><i class="icon-Arrow-Right"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <input type="hidden" id="web_path" value="<?php echo e(url('/')); ?>">
    <input type="hidden" name="plan_id" id="plan_id" value="">
    <input type="hidden" name="plan_price" id="plan_price" value="">
    <script src="https://js.braintreegateway.com/web/dropin/1.23.0/js/dropin.min.js"></script>
    <script type="text/javascript">
        document.querySelector('.show-btn').addEventListener('click', function() {
            document.querySelector('.sm-menu').classList.toggle('active');
        });
    </script>
    <script>
        function razorpay() {
            var plan_id = $("#plan_id").val();
            var plan_price = $("#plan_price").val();
            var webPath = $('#web_path').val();
            var url = webPath + '/doctor_subscription_payment?plan_id=' + encodeURIComponent(plan_id) + '&payment_type=3';;
            // Redirect to the constructed URL
            window.location.href = url;
        }

        function stripe() {
            var plan_id = $("#plan_id").val();
            var plan_price = $("#plan_price").val();
            var webPath = $('#web_path').val();
            var url = webPath + '/doctor_subscription_payment?plan_id=' + encodeURIComponent(plan_id) + '&payment_type=5';;
            // Redirect to the constructed URL
            window.location.href = url;
        }

        function get_plan_id(id, price, month) {
            $("#plan_id").val(id);
            $("#plan_price").val(price);

            const currencyText = price + ' / ' + month + ' <?php echo e(__("message.month")); ?>';
            $("#pland").text(currencyText);

            // Mostrar el precio inicial en USD
            document.getElementById('price_display').innerText = "$" + price;

            // Limpiar selecciones anteriores
            $("#payment_type_braintree").prop("checked", false);
            $("#payment_type_stripe").prop("checked", false);
            $("#payment_type_rave").prop("checked", false);
            $("#payment_type_razorpay").prop("checked", false);
            $("#payment_type_paystack").prop("checked", false);

            $("#razorpay_div").css("display", "none");
            $("#braintree_div").css("display", "none");
            $("#stripe_div").css("display", "none");
            $("#rave_div").css("display", "none");
            $("#show_book").css("display", "block");
            $("#paystack_div").css("display", "none");

            // -------- CONSULTA A API R4Conecta --------
            const commerceKey = "a1d475c269ec241518eae7b714a1d44b53319821683bb1ae3e9764e1f030f150";
            const moneda = "USD";
            const today = new Date().toISOString().split('T')[0]; // yyyy-mm-dd
            const message = `${today}${moneda}`;

            // Generar el TOKEN AUTHORIZATION
            const token = CryptoJS.HmacSHA256(message, commerceKey).toString(CryptoJS.enc.Hex);

            const headers = {
                "Content-Type": "application/json",
                "Authorization": token,
                "Commerce": commerceKey
            };

            const body = JSON.stringify({
                "Moneda": moneda,
                "Fechavalor": today
            });

            // Consumir la API
            fetch("https://r4conecta.mibanco.com.ve/MBbcv", {
                method: "POST",
                headers: headers,
                body: body
            })
            .then(response => response.json())
            .then(data => {
                console.log("Tasa BCV:", data);

                // Suponiendo que el campo que contiene la tasa es data.Tasa
                if (data.tipocambio) {
                    const tasa = parseFloat(data.tipocambio);
                    const totalBs = (price * tasa).toFixed(2);

                    // Mostrar precio en USD y en Bs
                    document.getElementById('price_display').innerText = `$ ${price} / Bs ${totalBs}`;
                    document.getElementById('tasa_bcv').innerText = `Tasa BCV: ${data.tipocambio.toFixed(2)}`
                } 
            })
            .catch(error => {
                console.error("Error al consumir la API R4Conecta:", error);
            });
        }

        function changeform(val) {
            if (document.querySelector('input[name="payment_type"]:checked')) {
                document.getElementById('beneficiary-form').style.display = 'block';
            } else {
                document.getElementById('beneficiary-form').style.display = 'none';
            }
        }

        async function bookshow() {
            const telefono = document.getElementById('telefonoDestino').value.trim();
            const referencia = document.getElementById('referencia').value.trim();
            // const cedula = document.getElementById('cedula').value.trim();
            // const banco = document.getElementById('banco').value.trim();
            // const monto = document.getElementById('monto').value.trim();


            // if (!telefono || !cedula || !banco || !monto) {
            //     alert('Por favor, completa todos los campos.');
            //     return;
            // }

            // Generar el TOKEN AUTHORIZATION (HMAC-SHA256)
            const commerceKey = "a1d475c269ec241518eae7b714a1d44b53319821683bb1ae3e9764e1f030f150";
            // const message = `${telefono}${monto}${banco}${cedula}`;

            const message = `${referencia}${telefono}`;

            // Generar el hash HMAC-SHA256 con CryptoJS
            const token = CryptoJS.HmacSHA256(message, commerceKey).toString(CryptoJS.enc.Hex);

            // Crear el payload
            // const payload = {
            //     TelefonoDestino: telefono,
            //     Cedula: cedula,
            //     Banco: banco,
            //     Monto: monto,
            //     Concepto: "PRUEBA"
            // };

            const payload = {
                referencia: referencia,
                telefono_origen: telefono,
            };

            // Llamada a la API
            try {
                const response = await fetch("https://r4conecta.mibanco.com.ve/MBconsulta_pm", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Authorization": token,
                        "Commerce": commerceKey
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok) {
                    alert(data.message);
                    console.log("Respuesta:", data);
                } else {
                    alert("Error en la transacción: " + (data.error || "No autorizado"));
                    console.error("Error:", data);
                }
            } catch (error) {
                console.error("Error en la conexión:", error);
                alert("Ocurrió un error al conectar con la API.");
            }
        }

        // function bookshow() {
        //     var slot = $('input[name="slot"]:checked').val();
        //     console.log(slot);
        //     if (slot == undefined) {
        //         alert("please choose payment type");
        //     }
        // }

        var form = document.querySelector('#payment-form');
        var client_token = "<?php echo e($token); ?>";

        braintree.dropin.create({
            authorization: client_token,
            selector: '#bt-dropin',
            paypal: {
                flow: 'vault'
            }
        }, function(createErr, instance) {
            if (createErr) {
                console.log('Create Error', createErr);
                return;
            }
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                instance.requestPaymentMethod(function(err, payload) {
                    if (err) {
                        console.log('Request Payment Method Error', err);
                        return;
                    }
                    document.querySelector('#nonce').value = payload.nonce;
                    form.submit();
                });
            });
        });



        // Obtener elementos
        const validateButton = document.getElementById("validate-button");
        const formFields = document.getElementById("form-fields");
        const beneficiaryForm = document.getElementById("beneficiary-form");

        // Agregar un evento de clic al botón de validación
        validateButton.addEventListener("click", function(event) {
            event.preventDefault(); // Prevenir el comportamiento por defecto del enlace

            // Ocultar el botón de validación
            validateButton.style.display = "none";
            
            // Mostrar el formulario de teléfono y referencia
            formFields.style.display = "block";
            
            // Opcional: Aquí puedes agregar la lógica para validar los datos o realizar otras acciones necesarias.
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('footer'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\probada\resources\views/user/doctor/subscription_plan.blade.php ENDPATH**/ ?>