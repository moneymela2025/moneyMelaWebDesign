<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MoneyMela | Trusted Partner for Financial Growth</title>
    <link rel="apple-touch-icon" sizes="180x180" href="public/images/icons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="public/images/icons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="public/images/icons/favicon-16x16.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="public/images/icons/favicon.ico" />
    <meta property="og:title" content="Peer to Peer Lending with Moneymela" />
    <meta property="og:site_name" content="Moneymela" />
    <meta property="og:url" content="https://moneymela.co.in/" />
    <meta property="og:description" content="A non-banking financial institution or non-bank financial company is a financial institution that does not have a full banking license or is not supervised by a national or international banking regulatory agency" />
   <?php require_once 'include/common_css.php' ?>
   <script src="https://www.google.com/recaptcha/api.js" async defer></script>
 <style>

</style>
</head>
    <body>
        <div>
            <?php require_once 'include/header.php' ?>
           <section id="loginWrapper">
                <div class="container">
                    <div class="loginWrapper">
                        <div class="col-lg-4 offset-lg-4 col-sm-8 offset-sm-2 col-12">
                            <div class="loginWrapperOuter">

                                <!-- Header -->
                                <div class="login-header">
                                    <h4 class="fs-4 fw-bolder mb-0">Login</h4>
                                </div>

                                <!-- User Type -->
                                <div class="mt-5 col-12">
                                    <label>Choose User Type <span class="star">*</span></label>

                                    <div class="d-flex form-check-inline justify-content-around">
                                        <label class="form-check">
                                            <input type="radio" name="role" value="1" class="form-check-input">
                                            Lender
                                        </label>
                                        <label class="form-check">
                                            <input type="radio" name="role" value="2" class="form-check-input">
                                            Borrower
                                        </label>
                                        <label class="form-check">
                                            <input type="radio" name="role" value="3" class="form-check-input">
                                            Channel Partner
                                        </label>
                                    </div>

                                    <span class="errorlabels d-none">Choose User Type.</span>
                                </div>
                                <!-- Form -->
                                <div class="card-body p-0 pt-3">
                                    <div class="tab-content p-0">
                                        <div class="form-row">
                                            <!-- UserID / Email -->
                                            <div class="form-group">
                                                <input type="text" id="txtCompanyCode" class="form-control" placeholder="Enter Your UserID / Email ID" style="display:none;">
                                                <input type="text" id="txtUserName" class="form-control" placeholder="Enter Your UserID / Email ID">
                                            </div>
                                        

                                            <div class="form-group position-relative">
                                                    <input type="password" id="txtPassword" class="form-control" placeholder="Enter Your Password">

                                                    <label for="showPassword" class="show-password-label">
                                                        <input type="checkbox" id="showPassword" hidden>
                                                        <i class="fa fa-eye" id="showPasswordLabel" aria-hidden="true" style="color: #E75B22; cursor:pointer;"></i>
                                                    </label>
                                                </div>

                                            <!-- Captcha -->                       
                                            <!-- <div class="form-box">
                                                <form id="myForm">                                               
                                                    <div class="g-recaptcha"
                                                        data-sitekey="6Ld5uhksAAAAAMTrAfBEL8xgukhzCv0IVyxXbpLd"
                                                        id="myRecaptcha">
                                                    </div>                                                
                                                    <button id="submitBtn" type="submit" class="fs-5 mt-3 pill_btn py-2 rounded-2 text-capitalize w-100">Submit</button>
                                                </form>
                                            </div> -->
                                            <div class="form-box">
                                                <form id="myForm">
                                                    <!-- Wrap your captcha for width control -->
                                                    <div class="captcha-wrap">
                                                        <div class="g-recaptcha"
                                                            data-sitekey="6Ld5uhksAAAAAMTrAfBEL8xgukhzCv0IVyxXbpLd"
                                                            id="myRecaptcha">
                                                        </div>
                                                    </div>

                                                    <button id="submitBtn" type="submit"
                                                        class="fs-5 mt-3 pill_btn py-2 rounded-2 text-capitalize w-100">
                                                        Submit
                                                    </button>
                                                </form>
                                            </div>
                                            <!-- <button type="submit" class="fs-5 mt-3 pill_btn py-2 rounded-2 text-capitalize w-100">Submit</button> -->
                                            <span class="d-block text-center mt-2">
                                                <a href="Forgotusername.html" class="logo_clr">Forget User ID </a> /
                                                <a href="Forgotpassword.html" class="logo_clr">Forget Password</a>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php require_once 'include/footer.php' ?>
        </div>
    <?php require_once 'include/common_js.php' ?>
<script>
    document.getElementById('showPasswordLabel').addEventListener('click', function () {

        const passwordInput = document.getElementById('txtPassword');
        const eyeIcon = this;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });
</script>


<script>
    // ------- reCAPTCHA FORM VALIDATION -------
    document.getElementById("myForm").addEventListener("submit", function (event) {
        const recaptcha = grecaptcha.getResponse();
        if (!recaptcha) {
            event.preventDefault();
            alert("Please verify reCAPTCHA");
            return false;
        }
    });

    // ------- FULL WIDTH + HEIGHT DECREASE -------
    function resizeCaptcha() {
        const wrap = document.querySelector(".captcha-wrap");
        const captcha = document.querySelector(".g-recaptcha");

        if (!wrap || !captcha) return;

        const originalWidth = 304;                 // default Google width
        const newWidth = wrap.offsetWidth;

        const scale = newWidth / originalWidth;

        captcha.style.transform = `scale(${scale})`;
        captcha.style.transformOrigin = "0 0";
    }

    // Apply scale after iframe loads
    window.onload = () => {
        setTimeout(resizeCaptcha, 700);
    };

    window.onresize = resizeCaptcha;
</script>



    </body>
</html>

