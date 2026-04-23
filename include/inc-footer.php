<footer class="section footer pt-0 overflow-visible" id="footer">
  <a class="footer-brochure" onclick="openForm('enquire')">
    <picture>
      <img src="<?php echo $imagesurl; ?>download-brochure-btn.svg" width="100" height="100" alt="Icons" />
    </picture>
  </a>
  <div class="theme-padding dark">
    <div class="rera-block">
      <div class="rera-qr">
        <picture>
          <source class="qr-png" class= srcset="<?php echo $imagesurl; ?>qr-code.webp" type="image/webp">
          <source class="qr-png" srcset="<?php echo $imagesurl; ?>qr-code.jpg" type="image/jpg">
          <img class="qr-png" src="<?php echo $imagesurl; ?>qr-code.jpg" width="100" height="100" alt="Icons" />
        </picture>
      </div>
      <div class="rera-img">
        <picture>
          <source srcset="<?php echo $imagesurl; ?>rera-icons.webp" type="image/webp">
          <source srcset="<?php echo $imagesurl; ?>rera-icons.png" type="image/png">
          <img src="<?php echo $imagesurl; ?>rera-icons.png" width="100" height="100" alt="Icons" />
        </picture>
      </div>
      <div class="rera-desc">
        <p>Site Address Aaradhya Avaan, Ground Floor, Shreepati Arcade, Nana Chowk, Kemps Corner, Gamdevi, Grant Road, Mumbai-400007</p>
        <a href="tel:02268680006" class="call-flex">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-phone-call">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
            <path d="M15 7a2 2 0 0 1 2 2" />
            <path d="M15 3a6 6 0 0 1 6 6" />
          </svg> 022-68680006
        </a>
      </div>
    </div>
    <div class="footer-block">
      <div class="footer-block-desc">
        <p>“Aaradhya Avaan” Project is being jointly developed by Shreepati Skies (R R Chaturvedi) (“Promoter 1”) and Man Vastucon LLP (“Promoter 2”) (collectively “Promoters”) via MahaRERA registration no. P51900048675. The details of the said Project are available on the website of MahaRERA at <a href="https://maharera.mahaonline.gov.in" target="_blank">https://maharera.mahaonline.gov.in</a> under registered projects. All Brochures/ Leaflets/ Pamphlets/ ads/ walk through presentations/ master plan/ layout plan or any other document including photographs, images, designs, 3D models, plans, specifications, layout, dimensions, facilities, vegetation, features, furniture &amp; fixtures, amenities and communication, are merely an artistic impression and imagination and may vary to actual project on site. The actual and physical features, amenities and facilities in the said Project or the flat/apartment/unit would be in accordance with plans and specifications approved by the competent authorities. The said Project is mortgaged in favour of IDBI Trusteeship Services Limited [acting as Security Trustee for IndusInd Bank Limited (‘the Lender’)]. No Objection Certificate from the Lender will be provided for sale of flat/apartment/unit in the said Project, if required.</p>
        <p>T&C apply. This Campaign namely &quot;Fortune Collection &quot; is offered for a limited period time and for the limited inventory. This Campaign is subject to change without notice and the sale of inventory is subject to availability. In the event of any disputes/ differences relating to this Campaign, the decision of Promoters shall be final and binding on the prospective customer.</p>
      </div>
      <div class="footer-block-logo">
        <picture>
          <source srcset="<?php echo $imagesurl; ?>shreepati-group-logo.webp" type="image/webp">
          <source srcset="<?php echo $imagesurl; ?>shreepati-group-logo.png" type="image/png">
          <img src="<?php echo $imagesurl; ?>shreepati-group-logo.png" width="100" height="100" alt="Icons" />
        </picture>
      </div>
    </div>
    <div class="social-icons">
      <?php if ($instagramurl != "") { ?>
        <a href="<?php echo $instagramurl; ?>" target="_blank" class="social__icon">
          <img src="<?php echo $imagesurl; ?>icons/instagram.svg" width="50" height="50" alt="Instagram" />
        </a>
      <?php } ?>
      <?php if ($facebookurl != "") { ?>
        <a rel="nofollow" aria-label="Social Link" href="<?php echo $facebookurl; ?>" target="_blank" class="social__icon">
          <img src="<?php echo $imagesurl; ?>icons/facebook.svg" width="50" height="50" alt="Facebook" />
        </a>
      <?php } ?>
      <?php if ($twitterurl != "") { ?>
        <a href="<?php echo $twitterurl; ?>" target="_blank" class="social__icon">
          <img src="<?php echo $imagesurl; ?>icons/twitter.svg" width="50" height="50" alt="Twitter" />
        </a>
      <?php } ?>
      <?php if ($linkedinurl != "") { ?>
        <a href="<?php echo $linkedinurl; ?>" target="_blank" class="social__icon">
          <img src="<?php echo $imagesurl; ?>icons/linkedin.svg" width="50" height="50" alt="Linkedin" />
        </a>
      <?php } ?>
      <?php if ($youtubeurl != "") { ?>
        <a rel="nofollow" aria-label="Social Link" href="<?php echo $youtubeurl; ?>" target="_blank" class="social__icon">
          <img src="<?php echo $imagesurl; ?>icons/youtube.svg" width="50" height="50" alt="Youtube" />
        </a>
      <?php } ?>
    </div>
    <div class="copyright-bar">
      <div class="columns is-multiline is-vcentered row-copyright">
        <div class="column is-12-mobile is-12-tablet is-8-desktop is-8-widescreen col-copyright">
          <div class="copyright-detail dark">
            <small><?php echo $copyrightname; ?> &copy; <?php echo date("Y"); ?> <?php echo $copyrighttext; ?></small>
            <small class="copyright-line">|</small><small> <a href="<?php echo $siteurl; ?>privacy-policy/" clas>Privacy Policy</a></small>
            <small class="copyright-line">|</small><small> <a href="<?php echo $siteurl; ?>sitemap.xml" target="_blank">Sitemap</a></small>
            <!-- <small>Powered by <a href='<?php echo $poweredbylink . $utmsource; ?>' class='powered-by-text' target="_blank"><?php echo $poweredby; ?></a></small> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<button class="scroll-to-top">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-up">
    <polyline points="18 15 12 9 6 15"></polyline>
  </svg>
</button>