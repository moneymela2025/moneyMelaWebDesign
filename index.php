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
            <section id="hero_section">
                <div class="swiper hero_slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="public/images/moneymella02.png" 
                                class="w-100 img-fluid"
                                loading="lazy"
                                alt="MoneyMela Financial Banner 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="public/images/moneymella03.png" 
                                class="w-100 img-fluid"
                                loading="lazy"
                                alt="MoneyMela Financial Banner 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="public/images/moneymella01.png" 
                                class="w-100 img-fluid"
                                loading="lazy"
                                alt="MoneyMela Financial Banner 3">
                        </div>
                    </div>
                    <!-- PAGINATION -->
                    <div class="swiper-pagination"></div>
                </div>
            </section>
            <section id="homeAbout" class="py-5">
                <div class="container">
                    <div class="homeAbout">
                        <div class="row g-5 align-items-center">
                            <!-- LEFT TEXT -->
                            <div class="col-sm-6">
                                <div class="heading text_justify">

                                    <h2 class="h1">
                                        About <br>
                                        <span class="logo_clr">MoneyMelaP2P</span>
                                    </h2>

                                    <p>
                                        Welcome to Moneymela, the premier peer-to-peer (P2P) fintech platform! We are dedicated
                                        to revolutionizing the way people access and manage financial services by connecting 
                                        borrowers and lenders directly, eliminating the need for traditional intermediaries.
                                    </p>

                                    <p>
                                        Moneymela Fintech Private Limited was founded with a clear vision: to establish a 
                                        digitally-driven peer-to-peer lending marketplace where individuals and enterprises 
                                        can access superior credit solutions without the complexities of traditional banking 
                                        or NBFC routes. We promote financial inclusion and ensure a safe, transparent 
                                        environment for both borrowers and lenders.
                                    </p>

                                    <a href="Aboutus.aspx" class="hero_btn btn_lg mt-4">Know more</a>
                                </div>
                            </div>
                            <!-- RIGHT IMAGE -->
                            <div class="col-sm-6 col-12 text-center">
                                <img src="public/images/homeAboutRight.png" 
                                    class="img-fluid ps-sm-5"
                                    alt="About MoneyMelaP2P">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Loan Categories -->
            <section id="loan_categories" class="py-5">
                <div class="container">
                    <div class="loan_categories">
                        <div class="heading mb-4 text-center">
                            <h2 class="h1">We are <span class="logo_clr">Offering</span></h2>
                        </div>
                        <div class="swiper loanProdutsSlider">
                            <div class="swiper-wrapper">

                                <!-- Personal Loan -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Personal Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/personalLoan.png" loading="lazy" alt="Personal Loan">
                                        </div>
                                        <a href="PersonalLoan.php" class="stretched-link">Personal <br> Loan</a>
                                    </div>
                                </div>

                                <!-- Business Loan -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Business Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/businessLoan.png" loading="lazy" alt="Business Loan">
                                        </div>
                                        <a href="Businessloan.php" class="stretched-link">Business <br> Loan</a>
                                    </div>
                                </div>

                                <!-- Education Loan -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Education Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/studyLoan.png" loading="lazy" alt="Education Loan">
                                        </div>
                                        <a href="Educationloan.php" class="stretched-link">Education <br> Loan</a>
                                    </div>
                                </div>

                                <!-- Travel Loan -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Travel Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/vacationfinance.png" loading="lazy" alt="Travel Loan">
                                        </div>
                                        <a href="Travelloan.php" class="stretched-link">Travel <br> Loan</a>
                                    </div>
                                </div>

                                <!-- Loan Consolidation -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Loan Consolidation">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/loanconsolidation.png" loading="lazy" alt="Loan Consolidation">
                                        </div>
                                        <a href="Debtconsolidationloan.php" class="stretched-link">Loan <br> Consolidation</a>
                                    </div>
                                </div>

                                <!-- Marriage Loan -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Marriage Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/marriageloan.png" loading="lazy" alt="Marriage Loan">
                                        </div>
                                        <a href="Marriageloan.php" class="stretched-link">Marriage <br> Loan</a>
                                    </div>
                                </div>

                                <!-- Credit Card Dues -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Credit Card Dues Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/creditcarddues.png" loading="lazy" alt="Credit Card Dues">
                                        </div>
                                        <a href="Creditcardrepaymentloan.php" class="stretched-link">Credit Card <br> Dues</a>
                                    </div>
                                </div>

                                <!-- MSME Loans -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="MSME Loans">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/msmeloans.png" loading="lazy" alt="MSME Loans">
                                        </div>
                                        <a href="Msmeloan.php" class="stretched-link">MSME <br> Loans</a>
                                    </div>
                                </div>

                                <!-- Bill Discounting -->
                                <div class="swiper-slide">
                                    <div class="loan_categoriesWrapper" title="Bill Discounting Loan">
                                        <div class="loan_categories__icon">
                                            <img src="public/images/loan/billdiscounting.png" loading="lazy" alt="Bill Discounting">
                                        </div>
                                        <a href="Billdiscountingloan.php" class="stretched-link">Bill <br> Discounting</a>
                                    </div>
                                </div>

                            </div>

                            <!-- Navigation Buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>

                        </div>
                    </div>
                </div>
            </section>
            <!-- End Loan Categories -->
            <section class="pt-5 pb-sm-0 pb-5 position-relative">
                <div class="container">
                    <!-- Hero Heading Section -->
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="heading py-5">
                                <h2 class="h1" style="--font-40: 60px;">
                                    Meet India's New <span class="logo_clr">Lending</span> Partner &
                                    <br>
                                    Get Easy <span class="logo_clr">Loan</span>
                                </h2>

                                <button class="pill_btn mt-5">Try Now</button>
                            </div>
                        </div>

                        <div class="col-lg-5 text-center">
                            <img src="public/images/home_about-02.png"
                                class="img-fluid float"
                                alt="MoneyMela Lending Partner"
                                loading="lazy">
                        </div>
                    </div>

                    <!-- Features Box Section -->
                    <div class="liveFeed mt-4">
                        <div class="row g-md-4 g-4">

                            <!-- Higher Returns -->
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="liveFeedWrapper">
                                    <div class="liveFeed_img">
                                        <img src="public/images/icons/wallet.png" width="70" alt="Higher Returns" loading="lazy">
                                        <div class="mmbg op5"></div>
                                    </div>

                                    <div class="liveFeed_text my-4">
                                        <div class="heading">
                                            <h2>Higher returns</h2>
                                            <p>
                                                Moneymela offers investors the potential for higher returns
                                                compared to traditional options such as stocks and bonds.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Diversification -->
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="liveFeedWrapper">
                                    <div class="liveFeed_img">
                                        <img src="public/images/icons/payment.png" width="70" alt="Diversification" loading="lazy">
                                        <div class="mmbg op5"></div>
                                    </div>

                                    <div class="liveFeed_text my-4">
                                        <div class="heading">
                                            <h2>Diversification</h2>
                                            <p>
                                                Diversify your portfolio by spreading your investments across multiple loans
                                                to reduce overall risk.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Control -->
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="liveFeedWrapper">
                                    <div class="liveFeed_img">
                                        <img src="public/images/icons/loan.png" width="70" alt="Investment Control" loading="lazy">
                                        <div class="mmbg op5"></div>
                                    </div>

                                    <div class="liveFeed_text my-4">
                                        <div class="heading">
                                            <h2>Control</h2>
                                            <p>
                                                Choose the specific loans you want to invest in, giving you complete control
                                                over your investment decisions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Transparency -->
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="liveFeedWrapper">
                                    <div class="liveFeed_img">
                                        <img src="public/images/icons/money-bag.png" width="70" alt="Loan Transparency" loading="lazy">
                                        <div class="mmbg op5"></div>
                                    </div>

                                    <div class="liveFeed_text my-4">
                                        <div class="heading">
                                            <h2>Transparency</h2>
                                            <p>
                                                Get clear and detailed information about borrowers and their loans—
                                                helping you make confident and informed investment choices.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Background Overlay -->
                <div class="mmbg op10"></div>
            </section>
            <section id="appFlow">
                <div class="container">
                    <div class="aboutSection">
                        <div class="position-relative">
                            <div class="row align-items-center">

                                <!-- LEFT IMAGE -->
                                <div class="col-md-5 d-none d-sm-block">
                                    <img src="public/images/appflow.png" class="img-fluid" alt="Loan Application Flow">
                                </div>

                                <!-- CENTER HEADING -->
                                <div class="col-md-3 text-center">
                                    <div class="heading mx-auto mb-sm-5 mb-3">
                                        <h1>
                                            How to apply loan through 
                                            <span class="logo_clr">MoneymelaP2P</span>
                                        </h1>
                                    </div>
                                </div>

                                <!-- RIGHT STEPS LIST -->
                                <div class="col-md-4">
                                    <div class="appFlowWrapper">
                                        <ul class="list-unstyled mb-0">

                                            <li class="bg-white mb-4 shadow-sm" data-step="01">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Create borrower account
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="02">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Complete the profile
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="03">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Submit loan request
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="04">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Verification process
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="05">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Loan listing & lender matching
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="06">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Select a loan proposal
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="07">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Loan disbursement
                                            </li>

                                            <li class="bg-white mb-4 shadow-sm" data-step="08">
                                                <img class="flowCheck" src="public/images/icons/check-logo.png" alt="">
                                                Loan repayment
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="emiCalcSection">
                <div class="container">
                    <div class="col-sm-10 offset-sm-1 col-12">
                        <!-- Heading -->
                        <div class="heading text-center mb-5">
                            <h2 class="h1">EMI <span class="logo_clr">Calculator</span></h2>
                        </div>
                        <div class="row align-items-center mb-4">

                            <!-- Left Panel – Sliders -->
                            <div class="col-lg-6">
                                <div class="view">

                                    <div class="details">

                                        <!-- Loan Amount -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center gap-4 detail">
                                                <p style="color: var(--logo-clr)">Amount</p>
                                                <p id="loan-amt-text" style="font-weight: 700; color: #000;"></p>
                                            </div>
                                            <input type="range" id="loan-amount" class="formRange"
                                                value="50000" min="10000" max="1000000" step="10000">
                                        </div>

                                        <!-- Duration -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center gap-4 detail">
                                                <p style="color: var(--logo-clr)">Duration</p>
                                                <p id="loan-period-text" style="font-weight: 700; color: #000;"></p>
                                            </div>
                                            <input type="range" id="loan-period" class="formRange"
                                                value="6" min="1" max="36" step="1">
                                        </div>

                                        <!-- Interest -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center gap-4 detail">
                                                <p style="color: var(--logo-clr)">% Interest</p>
                                                <p id="interest-rate-text" style="font-weight: 700; color: #000;"></p>
                                            </div>
                                            <input type="range" id="interest-rate" class="formRange"
                                                value="6.6" min="1" max="30" step="0.5">
                                        </div>

                                    </div>

                                    <!-- EMI Output -->
                                    <div>
                                        <p id="price-container" class="logo_clr fs-6">
                                            EMI: <span id="price">0</span>/mo
                                        </p>
                                    </div>

                                    <!-- Apply Now Button -->
                                    <button class="fs-6 pill_btn px-5 rounded-3" onclick="getloanData();">
                                        Apply Now
                                    </button>

                                </div>
                            </div>

                            <!-- Right Panel – Pie Chart -->
                            <div class="col-lg-6">
                                <div class="breakup">
                                    <canvas id="pieChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <!-- Summary Boxes -->
                        <div class="row g-sm-3 g-2 justify-content-sm-start justify-content-center">

                            <div class="col-sm-4 col-6">
                                <div class="text-center bg-white rounded-3 shadow-sm pt-3 pb-1">
                                    <p class="mb-sm-3 mb-1" style="color: var(--logo-clr)">Principal</p>
                                    <p id="cp" style="font-size: 24px; color: #130F31;"></p>
                                </div>
                            </div>

                            <div class="col-sm-4 col-6">
                                <div class="text-center bg-white rounded-3 shadow-sm pt-3 pb-1">
                                    <p class="mb-sm-3 mb-1" style="color: var(--logo-clr)">Interest</p>
                                    <p id="ci" style="font-size: 24px; color: #130F31;"></p>
                                </div>
                            </div>

                            <div class="col-sm-4 col-7">
                                <div class="text-center bg-white rounded-3 shadow-sm pt-3 pb-1">
                                    <p class="mb-sm-3 mb-1" style="color: var(--logo-clr)">Total Payable</p>
                                    <p id="ct" style="font-size: 24px; color: #130F31;"></p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
            <?php require_once 'include/footer.php' ?>
        </div>
    <?php require_once 'include/common_js.php' ?>
    </body>
</html>