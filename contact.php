
<!DOCTYPE html>

<html lang="zxx">


<head>
	<meta charset="utf-8" />
	<title>Ladachi Kulfi</title>
	<meta content="width=device-width, initial-scale=1.0" name="viewport" />
	<meta name="MobileOptimized" content="320" />

    <link rel="stylesheet" type="text/css" href="css/animate.css" />
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
	<link rel="stylesheet" type="text/css" href="css/fonts.css" />
	<link rel="stylesheet" type="text/css" href="css/flaticon.css" />
	<link rel="stylesheet" type="text/css" href="css/fullpage.min.css" />
	<link rel="stylesheet" type="text/css" href="css/demo.css" />
	<link rel="stylesheet" type="text/css" href="css/owl.carousel.css" />
	<link rel="stylesheet" type="text/css" href="css/owl.theme.default.css" />
	<link rel="stylesheet" type="text/css" href="css/magnific-popup.css" />

	<link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/style.css" />
	<link rel="stylesheet" type="text/css" href="css/responsive.css" />
	<link href="css/lightbox.css" rel="stylesheet" media="screen">
	<link rel="shortcut icon" type="image/png" href="images/logo/favicon.png" />
	<link href="https://fonts.googleapis.com/css2?family=Petit+Formal+Script&display=swap" rel="stylesheet">

</head>

<body class="demo-3">

<?php include("includes/header.php"); ?>

	<!-- ck navigation wrapper End -->
	<!-- ck fullpage wrapper start -->
	<div id="fullpage" class="fullpage-default">

          <div class="" style="padding-top: 80px;">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="ck_contact_inner_heading_wrapper float_left ">
						<h4>get in touch</h4>
						<h3>Leave A Message</h3>
					</div>
				</div>
				<div class="col-lg-10 offset-lg-1 col-md-12 col-sm-12 col-12">
                    <form method="post" action="js/sendenquiry.php">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="form-pos contect_form1">
                                    <div class="form-group i-name">

                                        <input type="text" class="form-control require" name="first_name" required="required" placeholder="First Name">

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-pos contect_form1">
                                    <div class="form-group i-name">

                                        <input type="text" class="form-control require" name="last_name" required="required" placeholder="Last Name">

                                    </div>
                                </div>
                            </div>
                            <!-- /.col-md-12 -->
                            <div class="col-lg-6 col-md-6">
                                <div class="form-e">
                                    <div class="form-group i-email contect_form1">
                                        <input type="email" class="form-control require" name="email" required="required" placeholder="Email" data-valid="email" data-error="Email should be valid.">

                                    </div>
                                </div>
                            </div>
                            <!-- /.col-md-12 -->
                            <div class="col-lg-6 col-md-6">
                                <div class="form-s">
                                    <div class="form-group i-subject contect_form1">

                                        <input type="text" class="form-control require" name="Subject" required="required" placeholder="Subject">

                                    </div>
                                </div>
                            </div>
                            <!-- /.col-md-12 -->
                            <div class="col-md-12">
                                <div class="form-m">
                                    <div class="form-group i-message contect_form1">

                                        <textarea class="form-control require" name="message" required="" rows="5" id="messageTen" placeholder="Message"></textarea>

                                    </div>
                                </div>
                            </div>
                            <!-- /.col-md-12 -->
                            <div class="col-md-12">
                                <div class="tb_es_btn_div">
                                    <div class="response"></div>
                                    <div class="tb_es_btn_wrapper conatct_btn2 cont_bnt">
                                        <button type="submit" class="contact-submit">Send Message !</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
			</div>
		</div>
	</div>

	</div>


	<?php include("includes/footer.php"); ?>

</body>

</html>