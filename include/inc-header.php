<?php if ($captcha) { ?>
  <style>
    .sticky-bottom-form .col-form {
      position: relative;
      width: 16.5%;
      float: left;
      padding: 0 15px;
      margin: 0 0 10px !important;
    }

    @media screen and (max-width: 1024px) {
      .sticky-bottom-form .col-form {
        width: 50%;
        margin: 0 0 15px !important;
      }

      .sticky-bottom-form-inner {
        bottom: -220px;
      }
    }
  </style>
<?php } ?>


<?php


function getRandomValueFromArray($array)
{
  $randomKey = array_rand($array);
  $randomValue = $array[$randomKey];
  return $randomValue;
}

$random_val = getRandomValueFromArray($a);

$message = "Notice: ";
if (!$crmintegration) {
  $message .= "Website has no CRM API integrated. ";
}
if (!$trackercodeintegration) {
  $message .= "Website has no tracker conversion. ";
}
$message .= "Please contact admin.";
if (!$crmintegration || !$trackercodeintegration) { ?>
  <div class="sticky-notice"><span>
      <?= $message; ?>
    </span></div>
<?php } ?>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WVNP3DTG"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="header">
  <div class="columns is-vcentered is-mobile is-gapless">
    <div class="column col-header">
      <div class="laresidence-logo">
        <a href="<?php echo $siteurl; ?>">
          <picture>
            <source srcset="<?php echo $imagesurl; ?>avan-logo.png" type="image/webp">
            <source srcset="<?php echo $imagesurl; ?>avan-logo.png" type="image/jpeg">
            <img src="<?php echo $imagesurl; ?>avan-logo.png" alt="Logo" width="200" height="61" style="width:63%;" class="avan-logo" />
          </picture>
        </a>
      </div>
    </div>
    <div class="column col-header call-flex-wrapper">
      <a href="tel:02268680006" class="call-flex">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-phone-call">
          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
          <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
          <path d="M15 7a2 2 0 0 1 2 2" />
          <path d="M15 3a6 6 0 0 1 6 6" />
        </svg> 022-6868-0006
      </a>
      <div class="theme-logo">
        <a href="<?php echo $siteurl; ?>">
          <picture>
            <img src="<?php echo $imagesurl; ?>logo.svg" alt="<?php echo $sitename; ?> Logo" width="200" height="61" />
          </picture>
        </a>
      </div>
    </div>
    <?php /*/ ?>
    <div class="column col-header">
      <div class="theme-menu-wrapper">
        <?php if ($page == "home") { ?>
          <div id="menu-trigger" class="menu-trigger insomenu-bars" onclick="menuresponsive()"> <span></span> </div>
          <nav class="theme-menu">
            <ul>
              <li class="menu-item"> <a class="menu-link active" href="#home" onclick="menuresponsiveclose()">
                  Home
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-aboutcompany" onclick="menuresponsiveclose()">
                  About Us
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-amenities" onclick="menuresponsiveclose()">
                  Amenities
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-connectivity" onclick="menuresponsiveclose()">
                  Connectivity
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-location" onclick="menuresponsiveclose()">
                  Location
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-floorplans" onclick="menuresponsiveclose()">
                  Floor Plans
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#section-gallery" onclick="menuresponsiveclose()">
                  Gallery
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="#footer" onclick="menuresponsiveclose()">
                  Contact Us
                </a> </li>
            </ul>
          </nav>
        <?php } else { ?>
          <div id="menu-trigger" class="menu-trigger insomenu-bars"> <span></span> </div>
          <nav class="theme-menu">
            <ul>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#home" onclick="menuresponsiveclose()">
                  Home
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-aboutcompany" onclick="menuresponsiveclose()">
                  About Us
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-amenities" onclick="menuresponsiveclose()">
                  Amenities
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-connectivity" onclick="menuresponsiveclose()">
                  Connectivity
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-location" onclick="menuresponsiveclose()">
                  Location
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-floorplans" onclick="menuresponsiveclose()">
                  Floor Plans
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#section-gallery" onclick="menuresponsiveclose()">
                  Gallery
                </a> </li>
              <li class="menu-item"> <a class="menu-link" href="<?php echo $siteurl; ?>#footer" onclick="menuresponsiveclose()">
                  Contact Us
                </a> </li>
            </ul>
          </nav>
        <?php } ?>
      </div>
    </div>
    <?php /*/ ?>
  </div>
</header>




<?php if ($page == "home") { ?>

    <a href="tel:02268680006" class="call-btn">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-phone">
        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
        </path>
      </svg>
    </a>
  <a href="javascript:void(0)" class="theme-btn sticky-btn-enquire" onclick="openForm('enquire')">Book a Site Visit</a>
  <a href="javascript:void(0)" class="theme-btn sticky-btn-enquire sticky-brochure" onclick="openForm('brochure')">Download
    Brochure</a>

  <div id="register-modal" class="theme-modal">
    <button class="close" aria-label="close" onclick="closeForm()">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    <div class="theme-modal-background"></div>
    <div class="modal-wrapper">
      <div class="modal-img">
        <picture>
          <source srcset="<?php echo $imagesurl; ?>modal/modal-bg.webp" type="image/webp">
          <source srcset="<?php echo $imagesurl; ?>modal/modal-bg.jpg" type="image/jpeg">
          <img src="<?php echo $imagesurl; ?>modal/modal-bg.jpg" width="165" height="165" alt="Collaboration Logo" />
        </picture>
      </div>
      <div class="theme-modal-card">
        <div class="theme-modal-card-body">
          <form class="nobottommargin" id="inquiry" name="scontactform" onsubmit="validateInquiryForm('inquiry')&disableButton()" action="<?php echo $siteurl; ?>include/inc-leads.php" method="post" novalidate autocomplete="off">
            <h3 id="leadmodaltitle" class="modal-title mb-2">Request a Callback</h3>
            <p class="mb-5 white-text">Find out more about your ticket to tropical luxury in the heart of Mumbai.</p>
            <div class="columns is-multiline is-mobile is-vcentered row-register">
              <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-register">
                <div class="col-form">
                  <input type="text" class="sm-form-control fname" name="fname" id="inquiry-fname" placeholder="Enter Name*" min-length="1" max-length="100" required />
                  <label class="error-msg1 fnameerror" id="inquiryformerror-1"></label>
                </div>
              </div>
              <?php /*/ ?>
            <div class="column is-12-mobile is-6-tablet is-6-desktop is-6-widescreen col-register">
              <div class="col-form">
                <input type="text" class="sm-form-control lname" name="lname" id="inquiry-lname" placeholder="Last Name*" min-length="1" max-length="100" required />
                <label class="error-msg1" id="inquiryformerror-2"></label>
              </div>
            </div>
            <?php /*/ ?>
              <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-register">
                <div class="col-form">
                  <input type="text" class="sm-form-control phone numeric custom-phone-control" name="phone" id="inquiry-phone" maxlength="11" placeholder="Enter Mobile Number*" pattern="^[6-9]{6,14}$" required>
                  <input type="hidden" name="cc" value="+91">
                  <label class="error-msg1" id="inquiryformerror-3"></label>
                </div>
              </div>
              <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-register">
                <div class="col-form">
                  <input type="text" class="sm-form-control email" name="email" id="inquiry-email" placeholder="Enter Email Address*" required>
                  <label class="error-msg1" id="inquiryformerror-4"></label>
                </div>
              </div>
              <?php if ($captcha) { ?>
                <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen">
                  <div class="col-form">
                    <span class="captcha-sticky-query"><?= $math1 ?>+<?= $math2 ?>=</span>
                    <input type="text" class="sm-form-control captcha pl-80" name="captcha" id="inquiry-captcha" oninput="getvalue('inquiry',this.value)" placeholder="" required>
                    <label class="error-msg1" id="inquiryformerror-5"></label>
                  </div>
                  <input type="hidden" id="inquiry-query_result" name="query_result" value="<?= $captcharesult ?>">
                </div>
              <?php } ?>
              <input type="hidden" name="formtype" id="formtype" value="enquire" />
              <input type="hidden" name="tracker_code" value="<?php echo isset($_GET['tracker_code']) ? $_GET['tracker_code'] : ''; ?>">
              <input type="hidden" name="gclid" value="<?php echo isset($_GET['gclid']) ? $_GET['gclid'] : ''; ?>">
              <input type="hidden" name="site_url" value="<?= $url; ?>">
              <input type="hidden" name="contact" value="">
              <input type="hidden" name="random_val" value="<?php echo $random_val; ?>">
              <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-register">
                <button class="theme-btn full-width inquiry-submit white-btn" type="submit" id="inquiry-submit" name="submit" value="submit"><span>Submit</span></button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div id="sticky-bottom-form" class="sticky-bottom-form clearfix">
    <div class="sticky-bottom-form-inner">
      <form class="nobottommargin clearfix" id="contactform-bottom" name="contactform-bottom" onsubmit="validateInquiryForm('inquiry1')&disableButton()" action="<?php echo $siteurl; ?>include/inc-leads.php" novalidate="novalidate" method="post">
        <div class="row-form">
          <div class="col-form-title" onclick="opencForm()">
            <h3>Request a Callback</h3>
            <span class="close-form"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg></span>
          </div>
          <div class="col-form">
            <input type="text" class="sm-form-control fname" name="fname" id="inquiry1-fname" placeholder="Enter Name*" min-length="1" max-length="100" required />
            <label class="error-msg1" id="inquiry1formerror-1"></label>
          </div>
          <?php /*/ ?>
          <div class="col-form">
            <input type="text" class="sm-form-control fname" name="lname" id="inquiry1-lname" placeholder="Last Name*" min-length="1" max-length="100" required />
            <label class="error-msg1" id="inquiry1formerror-2"></label>
          </div>
          <?php /*/ ?>
          <div class="col-form">
            <input type="text" class="sm-form-control phone numeric custom-phone-control" name="phone" id="inquiry1-phone" maxlength="11" placeholder="Enter Mobile Number*" pattern="^[6-9]{6,14}$" required>
            <label class="error-msg1" id="inquiry1formerror-3"></label>
          </div>
          <div class="col-form">
            <input type="text" class="sm-form-control email" name="email" id="inquiry1-email" placeholder="Enter Email Address*" required>
            <label class="error-msg1" id="inquiry1formerror-4"></label>
          </div>
          <?php if ($captcha) { ?>
            <div class="col-form">
              <span class="captcha-query"><?= $math1 ?>+<?= $math2 ?>=</span>
              <input type="text" class="sm-form-control captcha pl-80" name="captcha" id="inquiry1-captcha" oninput="getvalue('inquiry1',this.value)" placeholder="" required>
              <label class="error-msg1" id="inquiry1formerror-5"></label>
            </div>
            <input type="hidden" id="inquiry1-query_result" name="query_result" value="<?= $captcharesult ?>">
          <?php } ?>
          <input type="hidden" name="formtype" id="formtype" value="contact" />
          <input type="hidden" name="tracker_code" value="<?php echo isset($_GET['tracker_code']) ? $_GET['tracker_code'] : ''; ?>">
          <input type="hidden" name="gclid" value="<?php echo isset($_GET['gclid']) ? $_GET['gclid'] : ''; ?>">
          <input type="hidden" name="site_url" value="<?= $url; ?>">
          <input type="hidden" name="contact" value="">
          <input type="hidden" name="random_val" value="<?php echo $random_val; ?>">
          <div class="col-form col-form-btn" id="submit">
            <button id="inquiry1-submit" class="theme-btn white-btn full-width inquiry-submit1" type="submit" value="Sumbit"><span>Submit</span></button>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php } ?>