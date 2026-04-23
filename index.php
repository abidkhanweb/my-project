<?php require_once("inc-global.php"); ?>
<?php
$page = "home";
$pagename = "Home";
$title = "New Residential Projects in South Mumbai - Aaradhya Avaan";
$description = "Discover exclusive new launch residential projects in South Mumbai. Experience luxury living in prime locations. Your dream home awaits!";
$keywords = "3 BHK Luxury Apartments in South Mumbai, 4 BHK Luxury Apartments in South Mumbai, 5 BHK Luxury Apartments in South Mumbai";
$image = "seo";
/**JS & CSS**/
$onepagemenu = "yes";
$slider = "yes";
$swiperjs = "no";
$popup = "yes";
$counter = "no";
$accordian = "no";
$utm = "yes";


$gclid = $_REQUEST['gclid'];
$utm_placement = $_REQUEST['utm_placement'];

if (isset($gclid)) {
    setcookie('gclid', $gclid, time() + (86400 * 180));
}

if (isset($utm_placement)) {
    setcookie('utm_placement', $utm_placement, time() + (86400 * 180));
}
?>

<!DOCTYPE html>
<html id="<?php echo $page; ?>" dir="ltr" lang="en-US">

<head>
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17379249901">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17379249901');
</script>

<!-- Event snippet for Submit lead form conversion page
In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
<script>
function gtag_report_conversion(url) {
  var callback = function () {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  };
  gtag('event', 'conversion', {
      'send_to': 'AW-17379249901/svJgCJiVjIIbEO2did9A',
      'value': 1.0,
      'currency': 'INR',
      'event_callback': callback
  });
  return false;
}
</script>

<!-- End Google Tag Manager -->

    
  <?php require_once $head; ?>
  
  <style>
      .desktop-banner{
          display:block;
      }
      
            .mobile-banner{
                display:none;
            }
            
            
            @media only screen and (max-width:767px){
                      .desktop-banner{
          display:none;
      }
      
            .mobile-banner{
                display:block;
            }
            
            }
  </style>
  
  <script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '764037356134115');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=764037356134115&ev=PageView&noscript=1"
/></noscript>

  
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5NBCPSQ8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    
  <?php echo $block_body_start; ?>
  <?php require_once $header; ?>

  <section id="section-banner" class="section section-banner p-0">
    <?php /*/ ?>
    <div class="banner-image">
      <picture>
        <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-xs.webp" type="image/webp">
        <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-xs.jpg" type="image/jpeg">
        <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-sm.webp" type="image/webp">
        <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-sm.jpg" type="image/jpeg">
        <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-md.webp" type="image/webp">
        <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-md.jpg" type="image/jpeg">
        <source media="(max-width:1350px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-lg.webp" type="image/webp">
        <source media="(max-width:1350px)" srcset="<?php echo $imagesurl; ?>banner/banner-1-lg.jpg" type="image/jpeg">
        <source srcset="<?php echo $imagesurl; ?>banner/banner-1-xl.webp" type="image/webp">
        <source srcset="<?php echo $imagesurl; ?>banner/banner-1-xl.jpg" type="image/jpeg">
        <img src="<?php echo $imagesurl; ?>banner/banner-1-xl.jpg" width="1920" height="880" alt="Banner" />
      </picture>
    </div>
    <?php /*/ ?>
    <div id="main-slider" class="splide">
      <div class="splide__track">
        <ul class="splide__list">
          <li class="splide__slide">
            <div class="banner-image">
                
                <img src="media/images/banner/web3.jpg" class="desktop-banner" />
                <img src="media/images/banner/mob3.jpg" class="mobile-banner" />

            </div>
          </li>
          
          
          
          <!--<li class="splide__slide">-->
          <!--  <div class="banner-image">-->
          <!--      <img src="media/images/banner/web2.jpg" class="desktop-banner" />-->
          <!--      <img src="media/images/banner/mob2.jpg" class="mobile-banner" />-->
          <!--  </div>-->
          <!--</li>-->
          
          <!-- <li class="splide__slide">-->
          <!--  <div class="banner-image">-->
          <!--      <img src="media/images/banner/web1.jpg" class="desktop-banner" />-->
          <!--      <img src="media/images/banner/mob1.jpg" class="mobile-banner" />-->
          <!--  </div>-->
          <!--</li>-->
          
          <?php /*/ ?>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                 <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner2-sm.webp" type="image/webp"> 
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner2-sm-03-10.jpg" type="image/jpeg">
                 <source srcset="<?php echo $imagesurl; ?>banner/banner2-xl.webp" type="image/webp"> 
                <source srcset="<?php echo $imagesurl; ?>banner/banner2-xl-03-10.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/banner2-xl-03-10.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                 <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner3-sm.webp" type="image/webp"> 
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner3-sm-03-10.jpg" type="image/jpeg">
                 <source srcset="<?php echo $imagesurl; ?>banner/banner3-xl.webp" type="image/webp"> 
                <source srcset="<?php echo $imagesurl; ?>banner/banner3-xl-03-10.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/banner3-xl-03-10.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                 <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner4-sm.webp" type="image/webp"> 
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner4-sm-03-10.jpg" type="image/jpeg">
                 <source srcset="<?php echo $imagesurl; ?>banner/banner4-xl.webp" type="image/webp"> 
                <source srcset="<?php echo $imagesurl; ?>banner/banner4-xl-03-10.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/banner4-xl-03-10.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                 <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner5-sm.webp" type="image/webp"> 
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner5-sm-03-10.jpg" type="image/jpeg">
                 <source srcset="<?php echo $imagesurl; ?>banner/banner5-xl.webp" type="image/webp"> 
                <source srcset="<?php echo $imagesurl; ?>banner/banner5-xl-03-10.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/banner5-xl-03-10.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                 <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner6-sm.webp" type="image/webp"> 
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/banner6-sm-03-10.jpg" type="image/jpeg">
                 <source srcset="<?php echo $imagesurl; ?>banner/banner6-xl.webp" type="image/webp"> 
                <source srcset="<?php echo $imagesurl; ?>banner/banner6-xl-03-10.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/banner6-xl-03-10.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-1.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-1.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-1.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-1.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-1.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-2.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-2.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-2.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-2.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-2.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-3.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-3.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-3.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-3.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-3.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-4.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-4.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-4.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-4.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-4.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-5.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-5.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-5.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-5.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-5.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-6.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-6.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-6.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-6.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-6.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
          <li class="splide__slide">
            <div class="banner-image">
              <picture>
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-7.webp" type="image/webp">
                <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>banner/la-residence-res-7.jpg" type="image/jpeg">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-7.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>banner/la-residence-7.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>banner/la-residence-7.jpg" width="1920" height="880" alt="Banner" />
              </picture>
            </div>
          </li>
           <?php /*/ ?>
        </ul>
      </div>
      <!--<div class="splide__arrows">-->
      <!--  <button class="splide__arrow splide__arrow--prev" type="button" aria-controls="" aria-label="Go to last slide">-->
      <!--    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">-->
      <!--      <line x1="5" y1="12" x2="19" y2="12"></line>-->
      <!--      <polyline points="12 5 19 12 12 19"></polyline>-->
      <!--    </svg>-->
      <!--  </button>-->
      <!--  <button class="splide__arrow splide__arrow--next" type="button" aria-controls="" aria-label="Next slide">-->
      <!--    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">-->
      <!--      <line x1="5" y1="12" x2="19" y2="12"></line>-->
      <!--      <polyline points="12 5 19 12 12 19"></polyline>-->
      <!--    </svg>-->
      <!--  </button>-->
      <!--</div>-->
    </div>
  </section>

  <section id="section-captivating" class="section pb-0 section-captivating">
    <div class="container has-text-centered captivating-detail">
      <div class="section-title">
        <h2>Captivating South Mumbai's Heart with a Vibrant Spirit</h2>
      </div>
      <div class="captivating-desc mb-6">
        <p>In the heart of Mumbai's bustling metropolis lies the prestigious enclave of Tardeo, and within its confines, the MICL Aaradhya Avaan Tardeo, a new residential project in south Mumbai project stands tall as a beacon of luxury living. Mumbai, often referred to as the city of dreams, becomes the canvas for this masterpiece for luxury homes by MICL Group, offering not just homes but an epitome of opulence and architectural excellence. This residential haven, comprising two grand structures - Serano and Oceano, represents the epitome of luxury homes by MICL, setting new standards in the real estate landscape.</p>
        <p>The MICL Aaradhya Avaan Tardeo, Mumbai development offers a range of luxurious residences, including 3 BHK, 4 BHK, and 5 BHK luxury apartment in South Mumbai. The project's strategic location in Tardeo, one of the most sought-after neighborhoods, adds to its allure. This affluent area in South Mumbai is synonymous with sophistication, and Aaradhya Avaan seamlessly integrates into this elite landscape.</p>
      </div>
      <div class="columns is-multiline is-vcentered captivating-cols">
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/twintower.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">Statuesque Twin Towers Serano & Oceano</span>
          </div>
        </div>
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/residences.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">Spacious Arzay of 3, 4 & 5 Bed Residence</span>
          </div>
        </div>
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/clubhouse.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">Two Exclusive Clubhouses</span>
          </div>
        </div>
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/unique.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">A Curated Assortment of Amenities</span>
          </div>
        </div>
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/panaromic.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">A Multifarious Panaromic Views of the Sea & City</span>
          </div>
        </div>
        <div class="column is-12-mobile is-4-tablet is-2-desktop is-2-widescreen captivating-col">
          <div class="captivating-block">
            <div class="captivating-icon">
              <picture>
                <img src="<?php echo $imagesurl; ?>icons/address.svg" width="75" height="75" alt="Icon" />
              </picture>
            </div>
            <span class="is-uppercase">Tardeo, One of India's Most Elite Address</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="section-built" class="section overflow-visible section-built">
    <div class="built-detail">
      <?php /*/ ?>
      <div class="sunrise-element-block">
        <div class="built-img-sm1">
          <picture>
            <source srcset="<?php echo $imagesurl; ?>built/built-img-sm1.webp" type="image/webp">
            <source srcset="<?php echo $imagesurl; ?>built/built-img-sm1.jpg" type="image/jpeg">
            <img src="<?php echo $imagesurl; ?>built/built-img-sm1.jpg" width="479" height="383" alt="Built Image" />
          </picture>
        </div>
        <div class="sunrise-element">
          <div class="sunrise-logo">
            <picture>
              <source srcset="<?php echo $imagesurl; ?>icons/sun.webp" type="image/webp">
              <source srcset="<?php echo $imagesurl; ?>icons/sun.png" type="image/png">
              <img src="<?php echo $imagesurl; ?>icons/sun.png" width="250" height="60" alt="Logo" />
            </picture>
          </div>
          <div class="pluse-icon">
            <picture class="plusicon-without-hover">
              <img src="<?php echo $imagesurl; ?>icons/plusiconnew.svg" width="30" height="30" alt="Icon" />
            </picture>
            <picture class="plusicon-with-hover">
              <img src="<?php echo $imagesurl; ?>icons/plusicon.svg" width="30" height="30" alt="Icon" />
            </picture>
          </div>
        </div>
      </div>
      <div class="wave-element-block">
        <div class="built-img-sm2">
          <picture>
            <source srcset="<?php echo $imagesurl; ?>built/built-img-sm2.webp" type="image/webp">
            <source srcset="<?php echo $imagesurl; ?>built/built-img-sm2.jpg" type="image/jpeg">
            <img src="<?php echo $imagesurl; ?>built/built-img-sm2.jpg" width="479" height="383" alt="Built Image" />
          </picture>
        </div>
        <div class="wave-element">
          <div class="pluse-icon">
            <picture class="plusicon-without-hover">
              <img src="<?php echo $imagesurl; ?>icons/plusiconnew.svg" width="30" height="30" alt="Icon" />
            </picture>
            <picture class="plusicon-with-hover">
              <img src="<?php echo $imagesurl; ?>icons/plusicon.svg" width="30" height="30" alt="Icon" />
            </picture>
          </div>
          <div class="wave-logo">
            <picture>
              <source srcset="<?php echo $imagesurl; ?>icons/wave.webp" type="image/webp">
              <source srcset="<?php echo $imagesurl; ?>icons/wave.png" type="image/png">
              <img src="<?php echo $imagesurl; ?>icons/wave.png" width="250" height="60" alt="Logo" />
            </picture>
          </div>
        </div>
      </div>
      <?php /*/ ?>
      <div class="built-img">
        <picture>
          <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-xs.webp" type="image/webp">
          <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-xs.jpg" type="image/jpeg">
          <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-sm.webp" type="image/webp">
          <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-sm.jpg" type="image/jpeg">
          <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-md.webp" type="image/webp">
          <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update-md.jpg" type="image/jpeg">
          <source srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update.webp" type="image/webp">
          <source srcset="<?php echo $imagesurl; ?>built/built-img-30-09-update.jpg" type="image/jpeg">
          <img src="<?php echo $imagesurl; ?>built/built-img-30-09-update.jpg" width="1920" height="880" alt="Built Image" />
        </picture>
      </div>
    </div>
  </section>

  <section id="section-indulge" class="section theme-padding pt-0 section-indulge">
    <div class="indulge-detail">
      <div class="indulge-desc-inner">
        <div class="section-title has-text-centered">
          <h2>Indulge in the Finest Homes Offering Generous Living Spaces</h2>
        </div>
        <div class="indulge-desc">
          <p>The residences at Aaradhya Avaan redefine opulence with their meticulous design and thoughtful layouts. Offering a range of options from 3 BHK luxury apartment in South Mumbai to 5 BHK luxury apartment in South Mumbai is a testament to MICL's commitment to creating living spaces that go beyond the ordinary. The RERA carpet area, spanning from 1249 to 3138 sq ft, ensures not just spacious but truly opulent living spaces. However, what sets these New Residential Projects in South Mumbai apart is the incorporation of a deck in each unit, seamlessly integrating indoor and outdoor spaces and adding an extra dimension to the living experience.</p>
        </div>
      </div>
      <div class="columns is-multiline indulge-cols">
        <div class="column is-12-mobile is-12-tablet is-8-desktop is-8-widescreen indulge-col">
          <?php /*/ ?><h4 class="theme-blue">4 BHK</h4>
          <div class="indulge-tab-content-block">
            <div class="indulge-tab-content-inner">
              <span>RERA Carpet</span>
              <p>1249-1426 <sup>Sq Ft</sup></p>
              <span class="font-sm">( 116.0359-132.4797 <sup>Sq Mt</sup> )</span>
            </div>
            <div class="indulge-tab-content-inner">
              <span>Deck</span>
              <p>18-54 <sup>Sq Ft</sup></p>
              <span class="font-sm">( 1.67225-5.01676 <sup>Sq Mt</sup> )</span>
            </div>
            <div class="indulge-tab-content-inner">
              <span>Area</span>
              <p>1297-1480 <sup>Sq Ft</sup></p>
              <span class="font-sm">( 120.4952-137.4965 <sup>Sq Mt</sup> )</span>
            </div>
          </div><?php /*/ ?>
          <div class="indulge-tabs mb-5">
            <div class="tab-details section1">
              <div class="tab-list-block">
                <ul class="tab-list">
                  <li class="tab is-active" onclick="openTab(event,'tab2', 'section1')"><a><span class="font-bg">Luminous 03</span> Bed</a></li>
                  <li class="tab" onclick="openTab(event,'tab3', 'section1')"><a><span class="font-bg">Radiant 03</span> Bed</a></li>
                </ul>
              </div>
              <div class="tab-content">
                <div class="content-tab" id="tab2" style="display:block">
                  <div class="indulge-tab-content-block">
                    <div class="indulge-tab-content-inner">
                      <span>Area</span>
                      <p>1297 - 1316 <sup>Sq Ft</sup></p>
                    </div>
                  </div>
                </div>
                <div class="content-tab" id="tab3" style="display:none">
                  <div class="indulge-tab-content-block">
                    <div class="indulge-tab-content-inner">
                      <span>Area</span>
                      <p>1457 - 1481 <sup>Sq Ft</sup></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <button class="btn dark-btn enq-btn" id="myBtnthankyou">
            <a href="javascript:void(0)" onclick="openForm('brochure')">Check Price <img
                src="<?php echo $imagesurl; ?>icons/hoverwhitedownload.svg" class="pl-2">
            </a>
          </button>
        </div>
        <div class="column is-12-mobile is-12-tablet is-4-desktop is-4-widescreen indulge-col">
          <div class="indulge-slider">
            <div id="indulge-slider" class="splide">
              <div class="splide__track">
                <ul class="splide__list">
                  <li class="splide__slide">
                    <div class="indulge-image">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge1.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge1.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>indulge/indulge1.jpg" width="512" height="406" alt="Images" />
                      </picture>
                    </div>
                  </li>
                  <li class="splide__slide">
                    <div class="indulge-image">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge2.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge2.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>indulge/indulge2.jpg" width="512" height="406" alt="Images" />
                      </picture>
                    </div>
                  </li>
                  <li class="splide__slide">
                    <div class="indulge-image">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge3.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge3.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>indulge/indulge3.jpg" width="512" height="406" alt="Images" />
                      </picture>
                    </div>
                  </li>
                  <li class="splide__slide">
                    <div class="indulge-image">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge4.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>indulge/indulge4.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>indulge/indulge4.jpg" width="512" height="406" alt="Images" />
                      </picture>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="section-tropical" class="section border-top section-tropical">
    <div class="tropical-detail">
      <div class="tropical-tabs">
        <div class="tab-details section1">
          <div class="tab-list-block container">
            <ul class="tab-list">
              <li class="tab is-active" onclick="openTab(event,'tab1', 'section1')"><a>Wave House</a></li>
              <li class="tab" onclick="openTab(event,'tab2', 'section1')"><a>Sunrise House</a></li>
            </ul>
          </div>
          <div class="tab-content">
            <div class="content-tab" id="tab1" style="display:block">
              <div class="tropical-tab-block">
                <div class="tropical-content container">
                  <h4>The Vacation Never Ends</h4>
                  <p>A sprawling 18,000-square-foot tropical paradise for children and families redefines the "at-home" family vacation with a daily dose of games, leisure, and rejuvenation. Think lazy Kerala backwaters meeting lush tropical forests of the Amazon, all accessible by a high-speed lift. This oasis offers you your very own private slice of paradise.</p>
                </div>
                <div id="tropical-tab1-slider" class="splide">
                  <div class="splide__track">
                    <ul class="splide__list">
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave1.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave1.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/sliderwave1.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>01 / 03</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>The perfect retreat for you to unwind after a long day, our teen zone boasts an impressive collection of classic and modern games.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider1.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider1.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/waveslider1.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>01</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave2.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave2.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/sliderwave2.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>02 / 03</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Immerse yourself in a world of luxury and entertainment, where the sleek and modern design meets the thrilling and timeless game of bowling.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider2.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider2.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/waveslider2.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>02</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave3.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/sliderwave3.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/sliderwave3.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>03 / 03</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Designed to provide a safe and fun environment for kids and teens to hang out and explore their interests, our arcade area is equipped with the latest gaming consoles and high-tech amenities to keep them engaged and entertained for hours.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider3.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/waveslider3.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/waveslider3.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>03</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                  <div class="splide__arrows arrow-bottom">
                    <button class="splide__arrow splide__arrow--prev arrow-bottom" type="button" aria-controls="" aria-label="Go to last slide">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                      </svg>
                    </button>
                    <button class="splide__arrow splide__arrow--next arrow-bottom" type="button" aria-controls="" aria-label="Next slide">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="content-tab" id="tab2" style="display:none">
              <div class="tropical-tab-block">
                <div class="tropical-content container">
                  <h4>Upper Level Clubhouse</h4>
                  <p>A new dawn for clubs breaks here. This two-level club with the city's best views boasts 12,000 square feet of pure opulence. Just like London, Manhattan, or Paris—Sunrise House introduces a level of luxury that would impress even Mumbai's most discerning globe-trotting billionaires. With unparalleled dining and party experiences, this club showcases the finest curated offerings from every continent.</p>
                </div>
                <div id="tropical-tab2-slider" class="splide">
                  <div class="splide__track">
                    <ul class="splide__list">
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider1.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider1.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider1.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>01 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Prepare to be transported to a world of entertainment and opulence, with plush seating, state-of-the-art sound systems, and crystal-clear screens, our theatre is the ultimate destination for movie lovers and culture enthusiasts alike.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg1.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg1.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg1.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>01</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider2.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider2.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider2.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>02 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Get ready to challenge yourself, and transform your body and mind with our state-of-the-art gymnasium. With a focus on creating a supportive and motivating environment, our gymnasium is the perfect place to push your limits and achieve your fitness goals.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg2.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg2.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg2.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>02</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider3.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider3.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider3.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>03 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Experience the ultimate tranquillity in relaxation and rejuvenation at our luxurious hammam bath, where ancient traditions meet modern luxury.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg3.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg3.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg3.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>03</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider4.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider4.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider4.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>04 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Designed to provide the perfect setting for sports fans to gather and enjoy the game in style. Get ready to experience the ultimate game-day destination with our state-of-the-art sports lounge.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg4.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg4.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg4.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>04</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider5.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider5.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider5.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>05 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>A luxurious retreat with top-notch grooming and beauty services. From sleek and stylish decor to high-end technology and equipment, our salon is designed to provide luxurious treatments tailored to your individual needs and preferences.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg5.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg5.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg5.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>05</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider6.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider6.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider6.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>06 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Treat yourself to an unparalleled entertainment experience at our exclusive zone, where sophistication and luxury are seamlessly intertwined with excitement and fun. Whether you are celebrating a special occasion or having a night out with friends, our adult entertainment zone promises a unique and unforgettable experience that will leave you feeling energized and fulfilled.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg6.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg6.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg6.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>06</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider7.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider7.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider7.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>07 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>Celebrate life's most important milestones. Our grand and luxurious banquet hall is the crown jewel of our community functions, a breathtaking space that sets the stage for unforgettable moments and cherished memories all while enjoying world-class amenities and unparalleled service.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg7.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg7.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg7.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>07</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li class="splide__slide">
                        <div class="columns is-multiline is-gapless tropical-cols">
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-block col-middle">
                              <div class="col-middle-inner">
                                <div class="tropical-col-img">
                                  <picture>
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider8.webp" type="image/webp">
                                    <source srcset="<?php echo $imagesurl; ?>tropical/slider8.jpg" type="image/jpeg">
                                    <img src="<?php echo $imagesurl; ?>tropical/slider8.jpg" width="600" height="700" alt="Sliderwave Image" />
                                    <div class="tropical-pagination">
                                      <span>08 / 08</span>
                                    </div>
                                  </picture>
                                </div>
                                <div class="tropical-col-desc">
                                  <p>From intimate gatherings to extravagant celebrations, our private dining rooms offer an exclusive and personalized setting, perfect for creating unforgettable moments.</p>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="column is-12-mobile is-5-tablet is-5-desktop is-4-widescreen tropical-col">
                            <div class="tropical-col-img-2">
                              <picture>
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg8.webp" type="image/webp">
                                <source srcset="<?php echo $imagesurl; ?>tropical/sliderimg8.jpg" type="image/jpeg">
                                <img src="<?php echo $imagesurl; ?>tropical/sliderimg8.jpg" width="600" height="700" alt="Sliderwave Image" />
                                <div class="tropical-pagination-lg">
                                  <span>08</span>
                                </div>
                              </picture>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                  <div class="splide__arrows arrow-bottom">
                    <button class="splide__arrow splide__arrow--prev arrow-bottom" type="button" aria-controls="" aria-label="Go to last slide">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                      </svg>
                    </button>
                    <button class="splide__arrow splide__arrow--next arrow-bottom" type="button" aria-controls="" aria-label="Next slide">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="section-architectural" class="section pt-0 pb-0 overflow-visible section-architectural">
    <div class="architectural-detail">
      <div class="architectural-block">
        <div class="architectural-img">
          <picture>
            <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-xs.webp" type="image/webp">
            <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-xs.jpg" type="image/jpeg">
            <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-sm.webp" type="image/webp">
            <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-sm.jpg" type="image/jpeg">
            <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-md.webp" type="image/webp">
            <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>architectural/architectural-img-md.jpg" type="image/jpeg">
            <source srcset="<?php echo $imagesurl; ?>architectural/architectural-img.webp" type="image/webp">
            <source srcset="<?php echo $imagesurl; ?>architectural/architectural-img.jpg" type="image/jpeg">
            <img src="<?php echo $imagesurl; ?>architectural/architectural-img.jpg" width="1920" height="1080" alt="Architectural Image" />
          </picture>
        </div>
        <div class="architectural-desc">
          <div class="section-title">
            <h2>Designed by an Architectural Genius</h2>
          </div>
          <p>Immersed in a realm of artistic brilliance, the vision of Hafeez Contractor breathes life into the architectural masterpieces that grace the skyline. With a prestigious Padma Bhushan Award adorning his name, this Indian architectural design consultant firm has captivated the world with their boundless creativity and audacious executions.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="section-news" class="section pt-0 pb-0 section-news">
    <div class="news-detail">
      <div class="news-tab">
        <div class="tab-details section1">
          <div class="tab-list-block">
            <ul class="tab-list">
              <li class="tab is-active" onclick="openTab(event,'tab1', 'section1')"><a>North</a></li>
              <li class="tab" onclick="openTab(event,'tab2', 'section1')"><a>West</a></li>
              <li class="tab" onclick="openTab(event,'tab3', 'section1')"><a>South</a></li>
              <li class="tab" onclick="openTab(event,'tab4', 'section1')"><a>East</a></li>
            </ul>
          </div>
          <div class="tab-content">
            <div class="content-tab" id="tab1" style="display:block">
              <div class="news-img">
                <picture>
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news1-xs.webp" type="image/webp">
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news1-xs.jpg" type="image/jpeg">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news1-sm.webp" type="image/webp">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news1-sm.jpg" type="image/jpeg">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news1-md.webp" type="image/webp">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news1-md.jpg" type="image/jpeg">
                  <source srcset="<?php echo $imagesurl; ?>news/news1.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>news/news1.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>news/news1.jpg" width="1920" height="1080" alt="News Image" />
                </picture>
                <div class="news-title">
                  <h1>Racecourse View</h1>
                </div>
              </div>
            </div>
            <div class="content-tab" id="tab2" style="display:none">
              <div class="news-img">
                <picture>
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news2-xs.webp" type="image/webp">
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news2-xs.jpg" type="image/jpeg">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news2-sm.webp" type="image/webp">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news2-sm.jpg" type="image/jpeg">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news2-md.webp" type="image/webp">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news2-md.jpg" type="image/jpeg">
                  <source srcset="<?php echo $imagesurl; ?>news/news2.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>news/news2.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>news/news2.jpg" width="1920" height="1080" alt="News Image" />
                </picture>
                <div class="news-title">
                  <h1>Arabian Sea View</h1>
                </div>
              </div>
            </div>
            <div class="content-tab" id="tab3" style="display:none">
              <div class="news-img">
                <picture>
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news3-xs.webp" type="image/webp">
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news3-xs.jpg" type="image/jpeg">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news3-sm.webp" type="image/webp">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news3-sm.jpg" type="image/jpeg">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news3-md.webp" type="image/webp">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news3-md.jpg" type="image/jpeg">
                  <source srcset="<?php echo $imagesurl; ?>news/news3.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>news/news3.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>news/news3.jpg" width="1920" height="1080" alt="News Image" />
                </picture>
                <div class="news-title">
                  <h1>Queen’s Necklace View</h1>
                </div>
              </div>
            </div>
            <div class="content-tab" id="tab4" style="display:none">
              <div class="news-img">
                <picture>
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news4-xs.webp" type="image/webp">
                  <source media="(max-width:400px)" srcset="<?php echo $imagesurl; ?>news/news4-xs.jpg" type="image/jpeg">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news4-sm.webp" type="image/webp">
                  <source media="(max-width:600px)" srcset="<?php echo $imagesurl; ?>news/news4-sm.jpg" type="image/jpeg">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news4-md.webp" type="image/webp">
                  <source media="(max-width:1000px)" srcset="<?php echo $imagesurl; ?>news/news4-md.jpg" type="image/jpeg">
                  <source srcset="<?php echo $imagesurl; ?>news/news4.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>news/news4.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>news/news4.jpg" width="1920" height="1080" alt="News Image" />
                </picture>
                <div class="news-title">
                  <h1>Marine View</h1>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="section-ultimate" class="section theme-padding section-ultimate">
    <div class="ultimate-detail">
      <div class="section-title">
        <h2>Above all Else. and Close to Everything you Love</h2>
      </div>
      <div class="columns is-multiline is-vcentered ultimate-cols">
        <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen ultimate-col">
          <div class="location-points">
            <div class="location-points-wrapper">
              <h6>Hotels</h6>
              <div class="location-points-wrapper-inner">
                <p>St. Regis</p>
                <span>4.8</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Four Seasons</p>
                <span>5.1</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Trident Hotel</p>
                <span>5.1</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>ITC Grand Central</p>
                <span>5.5</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Taj Mahal Tower</p>
                <span>6.7</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Taj Mahal Palace</p>
                <span>6.8</span>
              </div>
            </div>
            <div class="location-points-wrapper">
              <h6>Connectivity</h6>
              <div class="location-points-wrapper-inner">
                <p>Nana Chowk</p>
                <span>0.5</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Mumbai Central</p>
                <span>1.8</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Bandra-Worli Sea Link</p>
                <span>13.2</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Eastern Express Highway</p>
                <span>19.5</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Western Express Highway</p>
                <span>20.7</span>
              </div>
            </div>
          </div>
          <div class="location-points">
            <div class="location-points-wrapper">
              <h6>Business Districts</h6>
              <div class="location-points-wrapper-inner">
                <p>Ballard Estate</p>
                <span>4.9</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Lower Parel</p>
                <span>5.3</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Nariman Point</p>
                <span>5.4</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Bandra Kurla Complex</p>
                <span>16.3</span>
              </div>
            </div>
            <div class="location-points-wrapper">
              <h6>Entertainment Hubs</h6>
              <div class="location-points-wrapper-inner">
                <p>Phoenix Palladium</p>
                <span>4.8</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Kamala Mills</p>
                <span>5.8</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Todi Mills</p>
                <span>6.0</span>
              </div>
            </div>
          </div>
          <div class="location-points">
            <div class="location-points-wrapper">
              <h6>Airport</h6>
              <div class="location-points-wrapper-inner">
                <p>Mumbai Domestic Airport</p>
                <span>18.9</span>
              </div>
              <div class="location-points-wrapper-inner">
                <p>Mumbai International Airport</p>
                <span>23.1</span>
              </div>
            </div>
          </div>
          <button class="btn dark-btn getdirection enq-btn" id="myBtnthankyou">
            <a href="https://goo.gl/maps/LUNYniEjZAgGPyk88" target="_blank">Get Direction <img
                src="<?php echo $imagesurl; ?>icons/hoverlocation.svg" class="pl-2">
            </a>
          </button>
        </div>
        <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen ultimate-col">
          <div class="theme-block">
            <div class="theme-block-img ultimate-map">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>ultimate/ultimate-map-22-11.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>ultimate/ultimate-map-22-11.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>ultimate/ultimate-map-22-11.jpg" width="500" height="430" alt="Ultimate Map" />
              </picture>
              <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>ultimate/ultimate-map-22-11.webp" data-ybox-group="ultimate map">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                  <line x1="12" y1="5" x2="12" y2="19"></line>
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php /*/ ?>
    <div class="ultimate-detail section1">
      <div class="columns is-multiline gap-5 is-vcentered ultimate-cols">
        <div class="column is-12-mobile is-6-tablet is-6-desktop is-6-widescreen ultimate-col">
          <div class="ultimate-desc mb-5">
            <div class="section-title">
              <h2>The Ultimate South Mumbai Experience</h2>
            </div>
            <p>Discover the epitome of space and elegance at Aaradhya Avaan's 3, 4, and 5-bed homes. With sprawling interiors and thoughtfully planned layouts, these new launch projects in south Mumbai redefine luxury living.</p>
          </div>
          <div class="ultimate-tabs">
            <div class="tab-details ">
              <div class="tab-list-block">
                <ul class="tab-list">
                  <li class="tab is-active" onclick="openTab(event,'tab1', 'section1')"><a>Schools and Colleges</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab2', 'section1')"><a>Hospitals</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab3', 'section1')"><a>Business districts </a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab4', 'section1')"><a>Entertainment hubs & clubs</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab5', 'section1')"><a>Connectivity</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab6', 'section1')"><a>Hotels</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                  <li class="tab" onclick="openTab(event,'tab7', 'section1')"><a>Temple</a>
                    <svg class="tab-arrow" xmlns="http://www.w3.org/2000/svg" width="70.108" height="23.462" viewBox="0 0 70.108 23.462">
                      <path id="Path_1252" data-name="Path 1252" d="M46.277,27.151,35.714,37.714a1.147,1.147,0,1,1-1.623-1.623l8.61-8.61H-22.341A1.173,1.173,0,0,1-23.5,26.323a1.173,1.173,0,0,1,1.159-1.159H42.668l-8.61-8.61a1.12,1.12,0,0,1,0-1.623,1.2,1.2,0,0,1,1.656,0L46.277,25.495a1.1,1.1,0,0,1,.331.828A1.238,1.238,0,0,1,46.277,27.151Z" transform="translate(23.5 -14.6)" fill="#252525" />
                    </svg>
                  </li>
                </ul>
              </div>
              <button class="btn dark-btn getdirection enq-btn" id="myBtnthankyou">
                <a href="https://goo.gl/maps/LUNYniEjZAgGPyk88" target="_blank">Get Direction <img
                    src="<?php echo $imagesurl; ?>icons/hoverlocation.svg" class="pl-2">
                </a>
              </button>
            </div>
          </div>
        </div>
        <div class="column is-12-mobile is-6-tablet is-6-desktop is-6-widescreen ultimate-col">
          <div class="tab-content">
            <div class="content-tab" id="tab1" style="display:block">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/schools-colleges.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/schools-colleges.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/schools-colleges.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab2" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/hospitals.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/hospitals.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/hospitals.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab3" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/business-districts.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/business-districts.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/business-districts.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab4" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/entertainment-hubs-clubs.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/entertainment-hubs-clubs.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/entertainment-hubs-clubs.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab5" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/connectivirt-airport.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/connectivirt-airport.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/connectivirt-airport.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab6" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/hotels.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/hotels.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/hotels.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
            <div class="content-tab" id="tab7" style="display:none">
              <div class="ultimate-img">
                <picture>
                  <source srcset="<?php echo $imagesurl; ?>ultimate/temples.webp" type="image/webp">
                  <source srcset="<?php echo $imagesurl; ?>ultimate/temples.jpg" type="image/jpeg">
                  <img src="<?php echo $imagesurl; ?>ultimate/temples.jpg" width="500" height="800" alt="Map Image" />
                </picture>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php /*/ ?>
  </section>

  <div class="theme-combine-section">
    <section id="section-gallery" class="section section-gallery">
      <div class="gallery-detail">
        <div class="section-title theme-padding">
          <h2>Unlock the Luxurious Life of Unparalleled Wellbeing</h2>
        </div>
        <div class="gallery-slider theme-padding pr-0">
          <div id="gallery-slider" class="splide">
            <div class="splide__track">
              <ul class="splide__list">
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img floorplan-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/floorplan1.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/floorplan1.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/floorplan1.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a href="javascript:void(0)" class="theme-btn plan-inquire-btn" onclick="openForm('plans')">Enquire Now</a>
                    </div>
                  </div>
                  <h4>floorplan 1</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img floorplan-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/floorplan2.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/floorplan2.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/floorplan2.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a href="javascript:void(0)" class="theme-btn plan-inquire-btn" onclick="openForm('plans')">Enquire Now</a>
                    </div>
                  </div>
                  <h4>floorplan 2</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/living-space.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/living-space.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/living-space.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/living-space.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Icon in the Sky</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider2.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider2.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider2.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider2.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Bowling Alley</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider3.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider3.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider3.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider3.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Lobby</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider4.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider4.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider4.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider4.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Sports Lounge</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider6.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider6.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider6.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider6.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Salon</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider7.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider7.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider7.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider7.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Hammam Bath</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider8.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider8.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider8.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider8.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Grand Atrium</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider9.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider9.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider9.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider9.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Midlevel Shot</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider10.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider10.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider10.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider10.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Living Space</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider11.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider11.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider11.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider11.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Master Suite</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider12.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider12.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider12.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider12.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Fitness Studio</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider13.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider13.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider13.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider13.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Infinity Leisure Pool</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider14.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider14.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider14.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider14.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Summer Garden</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider15.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider15.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider15.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider15.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Grand Portico Passage</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider16.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider16.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider16.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider16.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Arcade Area</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider17.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider17.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider17.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider17.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Panorama Pavilion</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider18.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider18.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider18.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider18.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Dining Domain</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider19.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider19.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider19.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider19.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Summer Garden</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider20.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider20.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider20.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider20.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Teen Zone</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider21.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider21.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider21.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider21.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Outdoor Farmers Cafe</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider22.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider22.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider22.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider22.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Theatre</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider23.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider23.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider23.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider23.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Architectural Icon</h4>
                </li>
                <li class="splide__slide">
                  <div class="theme-block">
                    <div class="theme-block-img">
                      <picture>
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider24.webp" type="image/webp">
                        <source srcset="<?php echo $imagesurl; ?>gallery/lastslider24.jpg" type="image/jpeg">
                        <img src="<?php echo $imagesurl; ?>gallery/lastslider24.jpg" width="400" height="280" alt="Gallery Image" />
                      </picture>
                      <a class="theme-block-icon yBox" href="<?php echo $imagesurl; ?>gallery/lastslider24.webp" data-ybox-group="gallery">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                          <line x1="12" y1="5" x2="12" y2="19"></line>
                          <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <h4>Opulent Bath Oasis</h4>
                </li>
              </ul>
            </div>
            <div class="splide__arrows arrow-bottom">
              <button class="splide__arrow splide__arrow--prev arrow-bottom" type="button" aria-controls="" aria-label="Go to last slide">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
              </button>
              <button class="splide__arrow splide__arrow--next arrow-bottom" type="button" aria-controls="" aria-label="Next slide">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="section-miclstory" class="section section-miclstory">
      <div class="miclstory-detail theme-padding has-text-centered">
        <div class="section-title">
          <h2>The MICL Story</h2>
        </div>
        <div class="miclstory-desc">
          <p>Welcome to MICL Group, the epitome of luxury living in Mumbai! With a legacy spanning over five decades, we take pride in our experience, trust, and holistic growth. As a pioneering real estate development organisation, we have crafted numerous residential and commercial properties that have become landmarks in Mumbai. Our commitment to excellence and innovation has made us a trusted name in the industry.</p>
        </div>
        <div class="columns is-multiline is-mobile miclstory-cols hideen-575">
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/port-infrastructure.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Port Infrastructure</span>
            </div>
          </div>
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/residential-buildings-and-township.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Residential Buildings and Township</span>
            </div>
          </div>
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/institutions-and-hospitals.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Institutions and Hospitals</span>
            </div>
          </div>
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/commercial.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Commercial</span>
            </div>
          </div>
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/industrial-and-it.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Industrial and IT</span>
            </div>
          </div>
          <div class="column miclstory-col">
            <div class="miclstory-block">
              <div class="miclstory-block-img">
                <picture>
                  <img src="<?php echo $imagesurl; ?>icons/roads-and-bridges.svg" width="60" height="60" alt="Icon" />
                </picture>
              </div>
              <span>Roads and Bridges</span>
            </div>
          </div>
        </div>

        <div id="story-slider" class="splide">
          <div class="splide__track">
            <ul class="splide__list">
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/port-infrastructure.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Port Infrastructure</span>
                </div>
              </li>
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/residential-buildings-and-township.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Residential Buildings and Township</span>
                </div>
              </li>
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/institutions-and-hospitals.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Institutions and Hospitals</span>
                </div>
              </li>
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/commercial.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Commercial</span>
                </div>
              </li>
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/industrial-and-it.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Industrial and IT</span>
                </div>
              </li>
              <li class="splide__slide">
                <div class="miclstory-block">
                  <div class="miclstory-block-img">
                    <picture>
                      <img src="<?php echo $imagesurl; ?>icons/roads-and-bridges.svg" width="60" height="60" alt="Icon" />
                    </picture>
                  </div>
                  <span>Roads and Bridges</span>
                </div>
              </li>
            </ul>
          </div>
          <div class="splide__arrows">
            <button class="splide__arrow splide__arrow--prev" type="button" aria-controls="" aria-label="Go to last slide">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
            <button class="splide__arrow splide__arrow--next" type="button" aria-controls="" aria-label="Next slide">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>
  </div>

  <section id="section-collaboration" class="section section-collaboration">
    <div class="container collaboration-detail">
      <div class="section-title has-text-centered mb-60">
        <h2>A Collaboration in Expertise</h2>
      </div>
      <div class="columns is-mobile is-multiline collaboration-cols">
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi5.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi5.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi5.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Technical & Engineering Expertise</h6>
          </div>
        </div>
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi1.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi1.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi1.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Architect</h6>
          </div>
        </div>
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi6.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi6.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi6.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Wind Analysis Consultant</h6>
          </div>
        </div>
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi2.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi2.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi2.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Interior Design Consultant</h6>
          </div>
        </div>
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi3.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi3.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi3.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Lighting Consultant</h6>
          </div>
        </div>
        <div class="column is-6-mobile is-4-tablet is-4-desktop is-4-widescreen collaboration-col">
          <div class="collaboration-logo-block">
            <div class="collaboration-logo-img">
              <picture>
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi4.webp" type="image/webp">
                <source srcset="<?php echo $imagesurl; ?>collaboration/colabi4.jpg" type="image/jpeg">
                <img src="<?php echo $imagesurl; ?>collaboration/colabi4.jpg" width="165" height="165" alt="Collaboration Logo" />
              </picture>
            </div>
            <h6>Structural Consultant</h6>
          </div>
        </div>
      </div>
    </div>
  </section>


  <?php require_once $footer; ?>


  <?php require_once $footscripts; ?>
    <script src="js/cookie.js"></script>
 <script src="js/url-tracking.js"></script>

  <script>
    const sections = document.querySelectorAll(".section");
    const navLi = document.querySelectorAll(".menu-item .menu-link");
    window.onscroll = () => {
      let current = "";

      sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - headerHeight - 100) {
          current = section.getAttribute("id");
        }
      });

      navLi.forEach((li) => {
        let href = li.getAttribute('href');
        if (href === "#" + current) {
          li.classList.add("active");
        } else {
          li.classList.remove("active");
        }
      });
    };
  </script>
  
 

  <?php echo $block_body_end; ?>
</body>

</html>