 <header class="fixed-header">
            <div class="top_menu">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-between">
                                <ul class="list-unstyled mb-0 d-flex gap-3">
                                    <li><a href="Aboutus.php">About Us</a></li>
                                    <li><a href="Privacypolicies.php">Privacy Policies</a></li>
                                    <li><a href="Contact.php">Contact</a></li>
                                </ul>
                                <div class="d-sm-block d-none">
                                    <ul class="list-unstyled ms-auto mb-0 d-flex gap-5">
                                        <li style="--bg-url: url(images/icons/circle-mail.png)">
                                            <a href="mailto:support@moneymela.co.in">support@moneymela.co.in</a>
                                        </li>
                                        <li style="--bg-url: url(images/icons/circle-phone.png)">
                                            <a href="tel:+919124728950">+91 9124728950</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <!-- REMOVE ScriptManager (ASP.NET CONTROL) -->              
                <nav class="navbar navbar-expand-lg">

                    <div class="navbar-toggler border-0 p-0" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navtoggler_menu" aria-controls="navtoggler_menu" aria-expanded="false">
                        <div class="toggle">
                            <img src="public/images/icons/menu.png" width="24px" alt="">
                        </div>
                    </div>

                    <div class="navbar-brand me-sm-3 me-0">
                        <a href="Index.php" class="d-block">
                            <img src="public/images/logo.png" width="250px" alt="MoneyMela's Logo">
                        </a>
                    </div>

                    <!-- Mobile Sign In -->
                    <div class="d-md-none d-block">
                        <ul class="navbar-nav ms-auto gap-2 menu_outer align-items-start">
                            <li class="nav-item signUp ms-md-3">
                                <a class="nav-link" data-bs-toggle="collapse" href="#showSignup" role="button"
                                    aria-expanded="false" aria-controls="showSignup">Sign In</a>

                                <div class="end-0 mt-3 position-absolute collapse z-3" id="showSignup">
                                    <ul class="list-unstyled text-center">
                                        <li><a href="Login.php">Sign In</a></li>

                                        <li class="position-relative d-sm-none d-block">
                                            <hr>
                                            <span class="bg-white fw-semibold position-absolute px-2 small start-50 top-50 translate-middle text-nowrap">
                                                Create Account
                                            </span>
                                        </li>

                                        <li class="position-relative d-sm-block d-none">
                                            <hr>
                                            <span class="bg-white fw-semibold position-absolute px-2 small start-50 top-50 translate-middle">or</span>
                                        </li>

                                        <li class="mb-sm-2"><a href="Signup_lender.php">As a lender</a></li>
                                        <li class="mt-sm-0 mt-2 mb-sm-2"><a href="Signup_borrower.php">As a borrower</a></li>
                                        <li class="mt-sm-0 mt-2"><a href="CPsignup.php">As a Partner</a></li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Main Menu -->
                    <div class="collapse navbar-collapse" id="navtoggler_menu">
                        <ul class="navbar-nav mx-auto gap-2 menu_outer align-items-center">

                            <!-- Lender Dropdown -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Lender</a>

                                <ul class="dropdown-menu parentMenu rounded-3" style="--menu-width: 270px;">
                                    <ul class="list-unstyled mb-0 shadow border rounded-bottom rounded-start">
                                        
                                        <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white border-bottom position-relative dropdown_listMenu">
                                            <span class="d-block border p-2 rounded-1">
                                                <img src="public/images/icons/sm_menu01.png" width="25px" alt="">
                                            </span>
                                            <span>
                                                <h6 class="mb-0 fw-bold">Smart Investment</h6>
                                                <small class="small text-black-50">Let your money work for you</small>
                                            </span>
                                            <a href="Lender.php" class="stretched-link"></a>
                                        </li>

                                        <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white border-bottom position-relative dropdown_listMenu">
                                            <span class="d-block border p-2 rounded-1">
                                                <img src="public/images/icons/sm_menu02.png" width="25px" alt="">
                                            </span>
                                            <span>
                                                <h6 class="mb-0 fw-bold">Why to Invest</h6>
                                                <small class="small text-black-50">Let your money work for you</small>
                                            </span>
                                            <a href="Why_to_lend_through_us.php" class="stretched-link"></a>
                                        </li>

                                        <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white border-bottom position-relative dropdown_listMenu">
                                            <span class="d-block border p-2 rounded-1">
                                                <img src="public/images/icons/sm_menu03.png" width="25px" alt="">
                                            </span>
                                            <span>
                                                <h6 class="mb-0 fw-bold">How to Invest</h6>
                                                <small class="small text-black-50">Let your money work for you</small>
                                            </span>
                                            <a href="How_to_invest.php" class="stretched-link"></a>
                                        </li>

                                    </ul>
                                </ul>
                            </li>

                            <!-- Borrower Dropdown -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Borrower</a>

                                <ul class="dropdown-menu parentMenu rounded-3" style="--menu-width: 950px; --pos-left: -260px;">
                                    <ul class="list-unstyled mb-0 shadow border rounded-bottom rounded-start">

                                        <!-- Loan Products -->
                                        <li class="py-3 px-2 bg-white border-bottom dropdown_listMenu">
                                            <div class="d-flex gap-3 align-items-center">
                                                <span class="d-block border p-2 rounded-1">
                                                    <img src="public/images/icons/sm_menu01.png" width="25px" alt="">
                                                </span>
                                                <span>
                                                    <h6 class="mb-0 fw-bold">Loan Products</h6>
                                                    <small class="small text-black-50">Let your money work for you</small>
                                                </span>
                                            </div>

                                            <div class="row g-4 py-4 px-4">
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="PersonalLoan.php">Personal Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Travelloan.php">Travel Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Debtconsolidationloan.php">Debt Consolidation Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Marriageloan.php">Marriage Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Billdiscountingloan.php">Bill Discounting Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Educationloan.php">Education Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Medicalemergencyloan.php">Medical Emergency Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Businessloan.php">Business Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Msmeloan.php">MSME Loan</a></div>
                                                <div class="col-md-3 col-sm-4 col-6"><a class="dropSub_Menu" href="Creditcardrepaymentloan.php">Credit Card Repayment Loan</a></div>
                                            </div>
                                        </li>

                                        <!-- Borrower Submenu -->
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white position-relative dropdown_listMenu">
                                                    <span class="d-block border p-2 rounded-1">
                                                        <img src="public/images/icons/sm_menu02.png" width="25px" alt="">
                                                    </span>
                                                    <span>
                                                        <h6 class="mb-0 fw-bold">Why borrow from us</h6>
                                                        <small class="small text-black-50">Let your money work for you</small>
                                                    </span>
                                                    <a href="Why_to_borrow_from_us.php" class="stretched-link"></a>
                                                </li>
                                            </div>

                                            <div class="col-md-4">
                                                <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white position-relative dropdown_listMenu">
                                                    <span class="d-block border p-2 rounded-1">
                                                        <img src="public/images/icons/sm_menu03.png" width="25px" alt="">
                                                    </span>
                                                    <span>
                                                        <h6 class="mb-0 fw-bold">How to borrow</h6>
                                                        <small class="small text-black-50">Let your money work for you</small>
                                                    </span>
                                                    <a href="How_to_borrow.php" class="stretched-link"></a>
                                                </li>
                                            </div>

                                            <div class="col-md-4">
                                                <li class="d-flex gap-3 align-items-center py-3 px-2 bg-white position-relative dropdown_listMenu">
                                                    <span class="d-block border p-2 rounded-1">
                                                        <img src="public/images/icons/sm_menu04.png" width="25px" alt="">
                                                    </span>
                                                    <span>
                                                        <h6 class="mb-0 fw-bold">EMI Calculator</h6>
                                                        <small class="small text-black-50">Let your money work for you</small>
                                                    </span>
                                                    <a href="emicalculator.php" class="stretched-link"></a>
                                                </li>
                                            </div>
                                        </div>

                                    </ul>
                                </ul>
                            </li>

                            <li class="nav-item"><a href="Partner.php" class="nav-link">Be a Partner</a></li>
                            <li class="nav-item"><a href="support.php" class="nav-link">Support</a></li>
                        </ul>

                        <!-- Desktop Sign In -->
                        <div class="d-sm-block d-none">
                            <ul class="navbar-nav ms-auto gap-2 menu_outer align-items-center">
                                <li class="nav-item"><a href="Login.php" class="nav-link">Sign In</a></li>

                                <li class="nav-item signUp ms-md-3">
                                    <a class="nav-link" data-bs-toggle="collapse" href="#showSignup"
                                        role="button" aria-expanded="false" aria-controls="showSignup">Sign Up</a>

                                    <div class="end-0 mt-2 pt-1 position-absolute collapse z-3" id="showSignup">
                                        <ul class="list-unstyled text-center">
                                            <li><a href="lender_signup.php">As a lender</a></li>

                                            <li class="position-relative">
                                                <hr>
                                                <span class="bg-white fw-semibold position-absolute px-2 small start-50 top-50 translate-middle">or</span>
                                            </li>

                                            <li><a href="borrower_signup.php">As a borrower</a></li>

                                            <li class="position-relative">
                                                <hr>
                                                <span class="bg-white fw-semibold position-absolute px-2 small start-50 top-50 translate-middle">or</span>
                                            </li>

                                            <li><a href="CPsignup.php">As a Partner</a></li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>

                    </div>
                </nav>
            </div>
        </header>