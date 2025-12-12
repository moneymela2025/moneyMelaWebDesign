  <script src="public/js/jquery-3.6.3.min.js"></script>
    <script src="public/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.2.0/chart.min.js"></script>
  <script>
      var hero_slider = new Swiper(".hero_slider", {
          speed: 600,
          autoplay: {
              delay: 16000,
              disableOnInteraction: false,
          },
          pagination: {
              el: ".swiper-pagination",
              clickable: true
          },
          loop: true,
          effect: "creative",
          navigation: {
              nextEl: ".swiper-button-next",
              prevEl: ".swiper-button-prev"
          },
          creativeEffect: {
              prev: {
                  shadow: true,
                  translate: [0, 0, -400],
              },
              next: {
                  translate: ["100%", 0, 0],
              },
          },
      });

      // Testimonial Slider

      var tst_slider = new Swiper(".tst_slider", {
          speed: 600,
          autoplay: {
              delay: 16000,
              disableOnInteraction: false,
          },
          spaceBetween: 30,
          pagination: {
              el: ".swiper-pagination",
              clickable: true
          },
          slidesPerView: 2.2,
          loop: true,
          breakpoints: {
              200: {
                  slidesPerView: 1,
              },
              768: {
                  slidesPerView: 1.4,
              },
              992: {
                  slidesPerView: 2.2,
              }
          }

      });

      // Loan Products 
      var loanProdutsSlider = new Swiper(".loanProdutsSlider", {
          speed: 400,
          // autoplay: {
          //     delay: 6000,
          //     disableOnInteraction: false,
          // },
          spaceBetween: 20,
          navigation: {
              nextEl: ".swiper-button-next",
              prevEl: ".swiper-button-prev"
          },
          loop: true,
          breakpoints: {
              200: {
                  slidesPerView: 2.8,
                  spaceBetween: 10,
              },
              576: {
                  slidesPerView: 3,
                  spaceBetween: 10,
              },
              768: {
                  slidesPerView: 4,
              },
              992: {
                  slidesPerView: 7,
              }
          }
      });
  </script>
  <script>
      $(document).ready(function () {
          $('#loanForm').click(function (event) {
              var principal = $('#amount').val();
              var duration = $('#duration').val();
              var interestRate = 12;

              var monthlyInterestRate = interestRate / (12 * 100);
              var emi = (principal * monthlyInterestRate * ((1 + monthlyInterestRate) **
                  duration)) / (((1 + monthlyInterestRate) ** duration) - 1);
              var totalPrincipal = emi * duration;
              $('#emi').val(emi.toFixed(0));
              $('#totalPrincipal').val(totalPrincipal.toFixed(0));
              $('#results').fadeIn();
          });
      });
  </script>

  <script>
      function showDiv(e) {
          var div = $('#toastWrapper');
          e.preventDefault();
          if (div.hasClass('hiddensss')) {
              div.removeClass('hiddensss');
              div.slideDown(200);
              setTimeout(function () {
                  div.slideUp(200, function () {
                      div.addClass('hiddensss');
                  });
              }, 5000);
          }
      }
  </script>
  <script>
      // document.addEventListener("contextmenu", function (e) {
      //     e.preventDefault();
      // }, false);
      function sendOtp() {
          $('#forgotPassDiv').hide();
          // $('.loginWrapperOuter').append('<div class="d-flex mx-auto spinner-border" role="status"></div>').delay(3200).addClass('active');
          $('#enterOtpDiv').fadeIn(300);

          // if($('.loginWrapperOuter').hasClass('active')){
          //         $('.loginWrapperOuter').children().last().remove();
          //     alert('aaaa')
          // }
      }
  </script>
  
  <script>
      var P, R, N, pie, line;
      var loan_amt_slider = document.getElementById("loan-amount");
      var int_rate_slider = document.getElementById("interest-rate");
      var loan_period_slider = document.getElementById("loan-period");

      // update loan amount
      loan_amt_slider.addEventListener("input", (self) => {
          document.querySelector("#loan-amt-text").innerText =
              "₹"+ parseInt(self.target.value).toLocaleString("en-IN") ;
          P = parseFloat(self.target.value);
          displayDetails();
      });

      // update Rate of Interest
      int_rate_slider.addEventListener("input", (self) => {
          document.querySelector("#interest-rate-text").innerText =
              self.target.value + "%";
          R = parseFloat(self.target.value);
          displayDetails();
      });

      // update loan period
      loan_period_slider.addEventListener("input", (self) => {
          document.querySelector("#loan-period-text").innerText =
              self.target.value + " months";
          N = parseFloat(self.target.value);
          displayDetails();
      });

      // calculate total Interest payable
      function calculateLoanDetails(p, r, emi) {
          /*
            p: principal
            r: rate of interest
            emi: monthly emi
          */
          let totalInterest = 0;
          let yearlyInterest = [];
          let yearPrincipal = [];
          let years = [];
          let year = 1;
          let [counter, principal, interes] = [0, 0, 0];
          while (p > 0) {
              let interest = parseFloat(p) * parseFloat(r);
              p = parseFloat(p) - (parseFloat(emi) - interest);
              totalInterest += interest;
              principal += parseFloat(emi) - interest;
              interes += interest;
              if (++counter == 12) {
                  years.push(year++);
                  yearlyInterest.push(parseInt(interes));
                  yearPrincipal.push(parseInt(principal));
                  counter = 0;
              }
          }
          line.data.datasets[0].data = yearPrincipal;
          line.data.datasets[1].data = yearlyInterest;
          line.data.labels = years;
          return totalInterest;
      }

      // calculate details
      function displayDetails() {
          let r = parseFloat(R) / 1200;
          let n = parseFloat(N);

          let num = parseFloat(P) * r * Math.pow(1 + r, n);
          let denom = Math.pow(1 + r, n) - 1;
          let emi = parseFloat(num) / parseFloat(denom);

          let payabaleInterest = calculateLoanDetails(P, r, emi);

          /*let opts = '{style: "decimal", currency: "INR"}';*/
          let opts = { style: "currency", currency: "INR", minimumFractionDigits: 2, maximumFractionDigits: 2 };
          document.querySelector("#cp").innerText =
              parseFloat(P).toLocaleString("en-IN", opts);

          document.querySelector("#ci").innerText =
              parseFloat(payabaleInterest).toLocaleString("en-IN", opts);

          document.querySelector("#ct").innerText =
               parseFloat(parseFloat(P) + parseFloat(payabaleInterest)).toLocaleString(
                  "en-IN",
                  opts
              );

          document.querySelector("#price").innerText = parseFloat(emi).toLocaleString("en-IN", opts);

          pie.data.datasets[0].data[0] = P;
          pie.data.datasets[0].data[1] = payabaleInterest;
          pie.update();
          line.update();
      }

      // Initialize everything
      function initialize() {
          document.querySelector("#loan-amt-text").innerText =
              "₹" + parseInt(loan_amt_slider.value).toLocaleString("en-US");
          P = parseFloat(document.getElementById("loan-amount").value);

          document.querySelector("#interest-rate-text").innerText =
              int_rate_slider.value + "%";
          R = parseFloat(document.getElementById("interest-rate").value);

          document.querySelector("#loan-period-text").innerText =
              loan_period_slider.value + " months";
          N = parseFloat(document.getElementById("loan-period").value);

          line = new Chart(document.getElementById("lineChart"), {
              data: {
                  datasets: [{
                      type: "line",
                      label: "Yearly Principal paid",
                      borderColor: "rgb(54, 162, 235)",
                      data: []
                  },
                  {
                      type: "line",
                      label: "Yearly Interest paid",
                      borderColor: "rgb(255, 99, 132)",
                      data: []
                  }
                  ],
                  labels: []
              },

          });

          pie = new Chart(document.getElementById("pieChart"), {
              type: "doughnut",
              data: {
                  labels: ["Principal", "Interest"],
                  datasets: [{
                      label: "Home Loan Details",
                      data: [0, 0],
                      backgroundColor: ["rgb(0, 0, 235)", "rgb(255, 0, 0)"],
                      hoverOffset: 4
                  }]
              },
              options: {
                  plugins: {
                      title: {
                          display: true,
                          text: "Payment Breakup"
                      }
                  }
              }
          });
          displayDetails();
      }
      initialize();


      // Get Loan Data 

      function getloanData() {
          let loanAmt = document.getElementById("cp").innerHTML;
          let loanRoi = document.getElementById("ci").innerHTML;
          let loanDur = document.getElementById("loan-period-text").innerHTML;
          let loanPay = document.getElementById("ct").innerHTML;
          alert("Loan amount is " + loanAmt + " Total Interest " + loanRoi + " Total to pay " + loanPay + " with in " + loanDur);
      };
  </script>
  <!-- Team -->
  <script>
      $(document).ready(function () {

          $('.show_popup').click(function () {
              var teamDetails = $(this).attr("data-team-details");
              $('#team-set').php(teamDetails);
              var parentsName = $(this).parents('.teamDetailswrapperImg').addClass('intro');
              var imgName = $('.intro img').attr('src');
              $('#teamImg').attr("src", imgName);
          });
      });
      $(document).keyup(function (e) {
          if (e.keyCode === 27) {
              close_team();
          }
      });
      function close_team() {
          $('#team-set').empty();
          $('.teamDetailswrapperImg').removeClass('intro');
      };
  </script>
  <script>
      AOS.init();
  </script>
  <script>
      function showSuccess() {
          const demoDiv = document.getElementById('congrats');
          demoDiv.classList.add('visible');
      }
  </script>
  <!-- New -->
  <!-- ====================== -->
  <script>
      $(document).ready(function () {
          $('#phnbrwres').on('input', function () {
              var inputText = $(this).val();
              if (inputText.length === 10) {
                  $('#validPhone').show();
              } else {
                  $('#validPhone').hide();
              }
          });
          $('#validPhone').click(function () {
              $('#phnbrwres').prop('disabled', true);
              $('#phnbrwres').css({ 'background-color': '#fcead8', 'color': '#b33b1b', 'border-color': '#fcead8', 'user-select': 'none' });
              $('#phoneOtpVerify').show();
          });
          $('#emlbrwres').on('input', function () {
              var emailText = $(this).val();
              var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
              if (emailPattern.test(emailText)) {
                  $('#validEmail').show();
              } else {
                  $('#validEmail').hide();
              }
          });

          $('#validEmail').click(function () {
              $('#emlbrwres').prop('disabled', true);
              $('#emlbrwres').css({ 'background-color': '#fcead8', 'color': '#b33b1b', 'border-color': '#fcead8', 'user-select': 'none' });
              $('#mailOtpVerify').show();
          });
      });
  </script>