<?php require_once("../inc-global.php"); ?>
<?php
$page = "thankyou";
$pagename = "thankyou";
$title = "Thank You - New Residential Projects in South Mumbai - Aaradhya Avaan";
$description = "Discover exclusive new launch residential projects in South Mumbai. Experience luxury living in prime locations. Your dream home awaits!";
$keywords = "3 BHK Luxury Apartments in South Mumbai, 4 BHK Luxury Apartments in South Mumbai, 5 BHK Luxury Apartments in South Mumbai";
$image = "seo";
/**JS & CSS**/
$onepagemenu = "no";
$slider = "no";
$swiperjs = "no";
$popup = "no";
$counter = "no";
$accordian = "no";
$utm = "yes";
?>

<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<head>
  <!-- Event snippet for Submit lead form conversion page -->
<script>
  gtag('event', 'conversion', {
      'send_to': 'AW-17379249901/svJgCJiVjIIbEO2did9A',
      'value': 1.0,
      'currency': 'INR'
  });
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17379249901"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17379249901');
</script>


<!-- End Google Tag Manager -->  
    
    
  <?php if (isset($_GET['reg']) && $_GET['reg'] == 'success') { ?>
    <meta http-equiv="refresh" content="8;URL='<?php echo $siteurl; ?>" />
    <?php echo $block_conv_head; ?>
    <?php
    $name = isset($_GET['name']) ? $_GET['name'] : '';
    $email = isset($_GET['email']) ? $_GET['email'] : '';
    $phone = isset($_GET['phone']) ? $_GET['phone'] : '';
    if ($email != "") {
      require $leadsendmail;
    }
    ?>

    <!-- Open Brochure On New Page Start -->
    <?php
    $formtype = isset($_GET['formtype']) ? $_GET['formtype'] : '';
    if ($formtype == "brochure") { ?>

      <script>
        // const fileUrl = '<?php echo $siteurl . "download/brochure.pdf"; ?>';
        // const userAgent = navigator.userAgent.toLowerCase();

        // const isIPhone = /iphone/.test(userAgent);
        // const isMac = /macintosh/.test(userAgent);
        // const isSafari = /^((?!chrome|android).)*safari/i.test(userAgent);

        // if (isIPhone) {
        //   setTimeout(() => {
        //     window.location.href = fileUrl;
        //   }, 2000);
        // } else if (isMac) {
        //   setTimeout(() => {
        //     window.location.href = fileUrl;
        //   }, 2000);
        // } else if (isSafari) {
        //   setTimeout(() => {
        //     window.location.href = fileUrl;
        //   }, 2000);
        // } else {
        //   window.open("<?php echo $siteurl . 'download/brochure.pdf'; ?>", '_blank').focus();
        // }
      </script>

    <?php } ?>
    <!-- Open Brochure On New Page End -->


    <!-- Unlock Session Start-->
    <?php
    if ($formtype == "plans") {
      $_SESSION['eligibility'] = "valid";
    } ?>
    <!-- Unlock Session Start-->

  <?php } else { ?>
    <meta http-equiv="refresh" content="8;URL='<?php echo $siteurl; ?>'" />
  <?php } ?>


  <?php require_once $head; ?>
</head>

<body class="<?php echo $page; ?>">
    
  <!-- SLIDER -->
  
  <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WVNP3DTG"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

  <section class="thankyou-page thankydiv dark pt-5">
    <div class="thankyou-detail container">
      <div class="columns is-multiline is-vcentered thankyou-updates-cols">
        <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen thankyou-updates-col is-hidden-desktop has-text-left-touch">
          <div class="thankyou-block">
            <div class="section-title">
              <h2>Thank you for submitting your information.</h2>
            </div>
            <p>
              Our team will get in touch with you soon.
            </p>
            <button class="btn enq-btn" id="myBtnthankyou">
              <a href="<?php echo $siteurl; ?>download/micl-la-residence.pdf" download="">Download Brochure <img
                  src="<?php echo $imagesurl; ?>icons/hoverwhitedownload.svg" class="pl-2">
              </a>
            </button>
          </div>
        </div>
        <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen thankyou-updates-col">
          <div class="thankyou-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>thankyou/thankyou-img.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>thankyou/thankyou-img.png" type="image/png">
                <img src="<?php echo $imagesurl; ?>thankyou/thankyou-img.png" width="600" height="800" alt="Image" />
              </picture>
          </div>
        </div>
        <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen thankyou-updates-col is-hidden-mobile has-text-left-touch">
          <div class="thankyou-block">
            <div class="section-title">
              <h2>Thank you for submitting your information.</h2>
            </div>
            <p>
              Our team will get in touch with you soon.
            </p>
            <button class="btn enq-btn" id="myBtnthankyou">
              <a href="<?php echo $siteurl; ?>download/micl-la-residence.pdf" download="">Download Brochure <img
                  src="<?php echo $imagesurl; ?>icons/hoverwhitedownload.svg" class="pl-2">
              </a>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php /*/ ?>
  <div class="thankyou-block col-middle theme-bg">
    <div class="col-middle-inner has-text-centered">
      <div class="container thankyou-block-inner">
        <?php if (isset($_GET['reg']) && $_GET['reg'] == 'success') { ?>
          <h1 class="text-uppercase">Thank you for your interest!</h1>
          <p class="thankyou-msg">One of our representatives will contact you shortly with more information.</p>
        <?php } else { ?>
          <h1 class="text-uppercase">Thank you for your effort!</h1>
          <p class="thankyou-msg">Your detailed are failed to submit. Try again.</p>
        <?php } ?>
        <div class="thankyou-logo">
          <picture>
            <source srcset="<?php echo $imagesurl; ?>logo.webp" type="image/webp">
            <source srcset="<?php echo $imagesurl; ?>logo.png" type="image/png">
            <img loading="lazy" src="<?php echo $imagesurl; ?>logo.png" alt="<?php echo $sitename; ?> Logo">
          </picture>
        </div>
      </div>
    </div>
       <?php /*/ ?>


  <?php require_once $footscripts; ?>
  <?php echo $block_conv_body_end; ?>
</body>

</html>