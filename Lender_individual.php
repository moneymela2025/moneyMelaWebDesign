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
</head>

<body>
    <div>
        <?php require_once 'include/header.php' ?>
        <section id="loginWrapper">
            <div class="container">
                <div id="password_form">
                    <div class="loginWrapper">
                        <div class="col-lg-10 offset-lg-1 col-sm-8 offset-sm-2">
                            <div class="loginWrapperOuter">

                                <div class="login-headerr">
                                    <h4 class="fs-4 fw-bolder mb-0">Register As Lender</h4>
                                </div>

                                <div class="card-body pt-5">
                                    <form id="lenderForm">
                                        <div class="row">
                                            <div class="from-group col-12 col-sm-4">
                                                <label>First Name <span class="star">*</span></label>
                                                <input type="text" class="form-control" id="firstName" placeholder="Enter First Name">
                                            </div>
                                            <div class="from-group col-12 col-sm-4">
                                                <label>Middle Name</label>
                                                <input type="text" class="form-control" id="middleName" placeholder="Enter Middle Name">
                                            </div>
                                            <div class="from-group col-12 col-sm-4">
                                                <label>Last Name <span class="star">*</span></label>
                                                <input type="text" class="form-control" id="lastName" placeholder="Enter Last Name">
                                            </div>
                                            <div class="from-group col-12 col-sm-6 mt-3">
                                                <label>Email Id (optional)</label>
                                                <div class="input-group">
                                                    <input type="email" class="form-control mb-0" id="email" placeholder="Enter Email">
                                                    <button type="button" class="btn btn-outline-secondary">Send OTP</button>
                                                </div>
                                                <span class="error-message" id="emailError"></span>
                                            </div>
                                            <div class="from-group col-12 col-sm-6 mt-3">
                                                <label>Phone No. <span class="star">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" maxlength="10" class="form-control mb-0" id="phone" placeholder="Enter Phone Number">
                                                    <button type="button" class="btn btn-outline-secondary">Send OTP</button>
                                                </div>
                                                <span class="error-message" id="phoneError"></span>
                                            </div>


                                            <!-- PASSWORD -->
                                            <div class="from-group col-12 col-sm-6 mt-3 position-relative">
                                                <label>Password <span class="star">*</span></label>
                                                <input type="password" id="password" class="form-control" placeholder="Enter Password">

                                            <label for="showPassword" class="show-password-label">
                                                <input type="checkbox" id="showPassword" hidden>
                                                <i class="fa fa-eye" id="showPasswordLabel" aria-hidden="true" style="color: #E75B22; cursor:pointer;"></i>
                                            </label>
                                                <span class="error-message" id="passwordError"></span>
                                            </div>
                                            <div class="from-group col-12 col-sm-6 mt-3">
                                                <label>Confirm Password <span class="star">*</span></label>
                                                <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm Password">
                                                <span class="error-message" id="confirmPasswordError"></span>
                                            </div>

                                            <!-- CAPTCHA -->
                                            <div class="row mt-3">

                                            </div>
                                            <div class="col-12 mt-3">
                                                <input class="form-check-input" type="checkbox" id="termsCheck">
                                                <label class="form-check-label" for="checkId">
                                                    I have read all the <a href="#" target="_blank">policies</a>, I agree to moneymela use my data for their professional use only.
                                                </label>
                                                <br>
                                                <span class="error-message" id="termsError"></span>
                                            </div>

                                        </div>

                                        <!-- SUBMIT -->
                                        <div class="text-center mt-4">
                                            <button type="submit" class="d-inline fs-5 pill_btn py-2 rounded-2">Create Account</button>
                                            <span class="d-block my-2">Already have an account? <a href="#" class="logo_clr">Sign In</a></span>

                                            <div class="badgeRBI">
                                                <i class="fa-duotone fa-solid fa-badge-check fa-lg" style="--fa-primary-color:#15cb52;--fa-secondary-color:#15cb52;"></i>
                                                <span class="badgeRBI-text">RBI Certified NBFC - P2P - COR No: N - 04.00038</span>
                                            </div>
                                        </div>

                                    </form>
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
        document.getElementById('showPasswordLabel').addEventListener('click', function() {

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
</body>

</html>