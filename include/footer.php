  <footer id="footer">
            <div class="container">
                <div class="footer_container">
                    <div class="row g-4 justify-content-between">
                        <!-- Logo -->
                        <div class="col-md-4 col-sm-12">
                            <a href="index.php" class="footer_logo">
                                <img src="public/images/logow.png" width="280" alt="MoneyMela Logo">
                            </a>
                        </div>
                        <!-- Email Subscribe -->
                        <div class="col-sm-5">
                            <div class="form-group row g-0">
                                <div class="col-sm-7 col-12">
                                    <input type="email" id="emailInput" placeholder="Enter your email id" class="form-control" />
                                    <small id="emailError" class="text-danger small d-block mt-1" style="display:none;">
                                        Invalid Email ID
                                    </small>
                                    <span class="text-light text-opacity-50 small d-sm-block d-none">
                                        Let's see you in your inbox
                                    </span>
                                </div>

                                <div class="col-sm-5 col-12">
                                    <button class="pill_btn rounded-0 fs-6 px-3 w-100" onclick="openThankYouModal();">
                                        Subscribe Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Popup -->
            <div id="thankyouModal" class="modalCustom" style="display:none;">
                <div class="modalContent">
                    <div class="congrats">
                        <div class="congrats_inner">

                            <div class="congrats_imgWrapper">
                                <img src="public/images/success.gif" alt="">
                            </div>

                            <div class="congrats_textWrapper text-center mt-4">
                                <h5 class="fs-1 logo_clr" style="font-family: var(--cursive-font);">Thank You</h5>

                                <span class="text-dark text-opacity-75">
                                    Thank you for visiting our website.  
                                    Our relationship team will get in touch with you shortly.
                                </span>

                                <button class="btn_invers btn_sm hero_btn mt-4 mx-auto" onclick="closeThankYouModal();">
                                    OK
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Social Links -->
            <div class="footer_contactLinks">
                <div class="container">
                    <div class="row g-sm-0 g-3">

                        <div class="col-md-6 col-sm-12">
                            <div class="footer_connect_link">
                                <div class="heading d-flex align-items-center gap-4">
                                    <h2 style="--logo-clr:#fff; --font-36:22px; margin:0; --weight-700:400;">Follow Us :</h2>

                                    <ul class="list-unstyled d-flex gap-3 mb-0">
                                        <li><a href="https://www.facebook.com/moneymelaP2P" target="_blank"><img src="public/images/icons/facebook.png" width="35"></a></li>
                                        <li><a href="https://twitter.com/Moneymelap2p" target="_blank"><img src="public/images/icons/twitter.png" width="35"></a></li>
                                        <li><a href="https://www.instagram.com/moneymelap2p/" target="_blank"><img src="public/images/icons/instagram.png" width="35"></a></li>
                                        <li><a href="https://www.linkedin.com/company/moneymela/" target="_blank"><img src="public/images/icons/linkedin.png" width="35"></a></li>
                                        <li><a href="https://www.youtube.com/@Moneymelap2p" target="_blank"><img src="public/images/icons/youtube.png" width="35"></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Download App (Hidden) -->
                        <div class="col-md-6 col-sm-12 d-none">
                            <div class="footer_download_link">
                                <div class="heading d-flex align-items-sm-center gap-4">
                                    <h2 style="--logo-clr:#fff; --font-36:22px; margin:0; white-space:nowrap;">Download app :</h2>
                                    <ul class="list-unstyled d-flex gap-3 mb-0 flex-wrap">
                                        <li><a href="#"><img src="public/images/icons/android.png" width="150"></a></li>
                                        <li><a href="#"><img src="public/images/icons/ios.png" width="150"></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Footer Links -->
            <div class="footer_links">
                <div class="container">
                    <div class="row g-sm-4 g-5 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5">
                        <div class="col">
                            <div class="footer_linksWrapper">
                                <h3 class="footer_title mb-4">Quick Links</h3>
                                <ul class="list-unstyled">
                                    <li><a href="Signup.php">Lender registration</a></li>
                                    <li><a href="Signup_Borrower.php">Borrower registration</a></li>
                                    <li><a href="Partner.php">Partner registration</a></li>
                                    <li><a href="emicalculator.php">EMI calculator</a></li>
                                    <li><a href="news_announcements.php">News & Announcements</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_linksWrapper">
                                <h3 class="footer_title mb-4">Policies</h3>
                                <ul class="list-unstyled">
                                    <li><a href="Privacypolicies.php">Privacy policy</a></li>
                                    <li><a href="Fair_practices_code.php">Fair practise code</a></li>
                                    <li><a href="Grievance_policy_and_escalation_matrix.php">Grievance Redressal Policy</a></li>
                                    <li><a href="public/images/sample-facility-agreement.pdf" target="_blank">Sample Loan agreement</a></li>
                                    <li><a href="Credit_Assessment_Methodology.php">Credit Assessment Methodology</a></li>
                                    <li><a href="Key_fact_statement.php">Key Fact statement</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_linksWrapper">
                                <h3 class="footer_title mb-4">Knowledge Center</h3>
                                <ul class="list-unstyled">
                                    <li><a href="Businessmodel.php">Business Model</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_linksWrapper">
                                <h3 class="footer_title mb-4">FAQ's</h3>
                                <ul class="list-unstyled">
                                    <li><a href="Faqs.php">Lender FAQ</a></li>
                                    <li><a href="Borrowerfaq.php">Borrower FAQ</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col">
                            <div class="footer_linksWrapper">
                                <h3 class="footer_title mb-4">Company</h3>
                                <ul class="list-unstyled">
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="Aboutus.php">About Us</a></li>
                                    <li><a href="Contact.php">Contact</a></li>
                                    <li><a href="Team.php">Teams</a></li>
                                    <li><a href="Career.php">Career</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- RBI Disclaimer -->
            <div class="container">
                <hr>
                <p class="text-white text_justify small my-5 text-opacity-50">
                    <i>
                        "Moneymela P2P Fintech Private Limited is registered as an NBFC-P2P with the Reserve Bank of India. The Reserve Bank of India does not accept any responsibility for the correctness of statements made by Moneymela P2P Fintech Private Limited and does not provide any assurance for repayment of loans."
                    </i>
                    <br><br>
                    The lending transaction is purely between lenders and borrowers. Moneymela P2P Fintech Private Limited does not guarantee recovery of the loan amount, fully or partially.
                    <br><br>
                    P2P lending is subject to risks. Lending decisions are at the sole discretion of the lender.
                </p>
            </div>

            <div class="bg-black py-3 text-center text-opacity-50">
                <p class="mb-0 text-white text-opacity-50">
                    © <span id="year"></span> <span class="logo_clr">MoneymelaP2P</span> | All Rights Reserved.
                </p>
            </div>
        </footer>
         <div class="rbi_logo fixed-element">
            <img alt="rbi_images" class="rbi_img w-75" src="public/images/rbilogo.png" />
        </div>
        <div class="whatsapp_float fixed-element">
            <a aria-label="Chat on WhatsApp" href="https://wa.link/dg3lbc">
                <img alt="Chat on WhatsApp" class="whatsapp_float_button" width="65px" src="public/images/WhatsApp_icon.png" />
            </a>
        </div>