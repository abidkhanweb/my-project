<!-- Modal -->
<div class="modal right fade bg-img" id="exampleModalCenter" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered col-md-12" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <c type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color: #ffffff94; font-size: 2rem;">&times;</span>
                </c>
            </div>
            <div class="modal-body col-md-11">
                <div class="bg-black">
                    <h5 class="form-title text-uppercase text-white">REQUEST A CALLBACK</h5>
                    <article class="">
                        <p class="text-white">Find out more about your ticket to tropical luxury in the
                            heart of Mumbai.</p>
                        <p id="allerror" class="text-danger font-bold"></p>
                        <form method="post" id="register-form" name="register-form">
                            <input type="hidden" id ="tracker_code" name="tracker_code" value="<?php echo isset($_GET['tracker_code']) ? $_GET['tracker_code'] : ''; ?>">
                            <input type="hidden" id="gclid" name="gclid" value="<?php echo isset($_GET['gclid']) ? $_GET['gclid'] : ''; ?>">
                            <div class="form-group">
                                <label class="text-white" for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name"
                                    required data-msg-required="Name field is required">
                            </div>
                            <div class="form-group">
                                <label class="text-white" for="mobile">Mobile No.</label>
                                <input type="text" class="form-control" id="mobile" name="mobile"
                                    placeholder="Enter Mobile Number" required
                                    data-msg-required="Mobile number field is required">
                            </div>
                            <div class="form-group">
                                <label class="text-white" for="email">Email ID</label>
                                <input type="text" class="form-control" id="email" name="email"
                                    placeholder="Enter Email ID" required
                                    data-msg-required="Email id field is required">
                            </div>
                            <input type="hidden" class="form-control" id="button_name" value="">
                            <!-- captcha -->
                            <?php
                                    $captchaSiteKey = CAPTCHA_SITE_KEY;
                                ?>
                            <?php /*/ ?>
                            <div class="form-group">
                                <label class="text-white" for="recaptcha"></label>
                                <div class="g-recaptcha " id="recaptcha" data-sitekey="<?php echo $captchaSiteKey; ?>"
                                    data-theme="light"
                                    style="transform: scale(0.77); -webkit-transform: scale(0.73); transform-origin: 0 0; -webkit-transform-origin: 0 0;">
                                </div>
                                <span class='text-danger' id="error_captcha"></span>
                            </div>
                            <!-- local captcha -->
                            <br>
                            <!-- <button type="submit" class="btn btn-danger common-btn" id="submit_btn">Submit
                                </button> -->
                            <?php /*/ ?>
                            <button type="submit" class="btn enq-btn" id="submit_btn">Submit </button>
                        </form>
                    </article>
                </div>
            </div>

        </div>
    </div>
</div>
</div>


<div class="stickydownbtn_cont"  style="">
  <a class="downloadbtn downloadbtn_left hover-slide-right" id="myBtnheaderleft">
    <span>Book a Site Visit</span>
  </a>
  <a class="downloadbtn downloadbtn_right hover-slide-right" id="myBtnheaderight">
    <span>Download Brochure</span>
  </a>
</div>

<div id="sticky-bottom-form" class="sticky-bottom-form clearfix" style="">
    <div class="sticky-bottom-form-inner">
        <form method="post" id="register-forms" name="register-forms">
            <!--<input type="hidden" id="tracker_codes" name="tracker_code" value="<?php // echo isset($_GET['tracker_code']) ? $_GET['tracker_code'] : ''; ?>">-->
            <input type="hidden" id="gclids" name="gclid" value="<?php echo isset($_GET['gclid']) ? $_GET['gclid'] : ''; ?>">
            <div class="form-group">
                <label class="text-white" for="name">Name</label>
                <input type="text" class="form-control" id="names" name="name" placeholder="Name"
                    required data-msg-required="Name field is required">
            </div>
            <div class="form-group">
                <label class="text-white" for="mobile">Mobile No.</label>
                <input type="text" class="form-control" id="mobiles" name="mobile"
                    placeholder="Mobile Number" required
                    data-msg-required="Mobile number field is required">
            </div>
            <div class="form-group">
                <label class="text-white" for="email">Email ID</label>
                <input type="text" class="form-control" id="emails" name="email"
                    placeholder="Email ID" required
                    data-msg-required="Email id field is required">
            </div>
            <input type="hidden" class="form-control" id="button_names" value="">
            <!-- captcha -->
            <?php
            $captchaSiteKey = CAPTCHA_SITE_KEY;
            ?>
            <?php /*/ ?>
            <div class="form-group">
                <label class="text-white" for="recaptcha"></label>
                <div class="g-recaptcha " id="recaptchas" data-sitekey="<?php echo $captchaSiteKey; ?>"
                    data-theme="light"
                    style="transform: scale(0.6); -webkit-transform: scale(0.6); transform-origin: 0 0; -webkit-transform-origin: 0 0;">
                </div>
                <span class='text-danger' id="error_captcha"></span>
            </div>
            <?php /*/ ?>
            <!-- local captcha -->
            <br>
            <!-- <button type="submit" class="btn btn-danger common-btn" id="submit_btn">Submit
        </button> -->
            <button type="submit" class="btn enq-btn" id="submit_btns">Submit </button>
        </form>
    </div>
</div>


<!-- Footer Section Start -->
<footer class="footer">
    <div class="d-none d-md-block">
        <div class="">

            <div class="col-md-12 download-footer-btn">
                <button id="myBtnDownload"><img src="assets/images/Download Brochure CTA.svg"
                        class="img-fluid"></button>
            </div>

            <div class="row align-items-center">
                <div class="col-md-10">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="">
                            <img src="assets/images/footerimg1.png" class="w-100">
                        </div>
                        <div class="">
                            <img src="assets/images/footerimg2.webp" class="w-100">
                        </div>
                        <div class="col-md-5">
                            <p class="text-left p-0 m-0 f-p">Site Address Aaradhya Avaan, Ground Floor, Shreepati
                                Arcade, Nana Chowk, Kemps Corner, Gamdevi, Grant Road, Mumbai-400007</p>
                            <p class="text-left p-0 m-0 f-p"><a class="navbar-brand call-sec" href="tel:+9102250550038"><img alt="logo" src="assets/images/callhover.svg" class="img-fluid call" />022-5055-0038</a></p>
                        </div>
                    </div>
                    <p class="footer-p">“Aaradhya Avaan” Project is being jointly developed by Shreepati Skies (R R Chaturvedi) (“Promoter 1”) and Man Vastucon LLP (“Promoter 2”) (collectively “Promoters”) via MahaRERA registration no. P51900048675. The details of the said Project are available on the website of MahaRERA at https://maharera.mahaonline.gov.in under registered projects. All Brochures/ Leaflets/ Pamphlets/ ads/ walk through presentations/ master plan/ layout plan or any other document including photographs, images, designs, 3D models, plans, specifications, layout, dimensions, facilities, vegetation, features, furniture & fixtures, amenities and communication, are merely an artistic impression and imagination and may vary to actual project on site. The actual and physical features, amenities and facilities in the said Project or the flat/apartment/unit would be in accordance with plans and specifications approved by the competent authorities. The said Project is mortgaged in favour of IDBI Trusteeship Services Limited [acting as Security Trustee for IndusInd Bank Limited (‘the Lender’)]. No Objection Certificate from the Lender will be provided for sale of flat/apartment/unit in the said Project, if required.</p>
                    <p class="footer-p">T&C apply. This Campaign namely "LA RESIDENCE" is offered for limited period and for the limited higher floor inventory. This Campaign is subject to change without notice and the sale of inventory is subject to availability. In the event of any disputes/ differences relating to this Campaign, the decision of Promoters shall be final and binding on the prospective customer.</p>
                    <p class="footer-p">Aaradhya Avaan © 2024. All Rights Reserved. | Privacy-Policy | <a class="sitemap-link" href="../sitemap.xml" target="_blank">Sitemap</a></p>
                </div>
                <div class="col-md-2 mx-auto text-center">
                    <img src="assets/images/footershreepatilogo.webp" class="img-fluid">
                </div>

            </div>

        </div>
    </div>
    <div class="d-block d-md-none">
        <div class="">
            <div class="col-md-12 download-footer-btn position-sticky">
                <button class="btnnone" id="myBtnDownload"><img src="assets/images/Download Brochure CTA.svg"
                        class="img-fluid"></button>
            </div>
        </div>
        <p class="text-center p-0 m-0 f-p">Site Address Aaradhya Avaan, Ground Floor, Shreepati Arcade, Nana Chowk,
            Kemps Corner, Gamdevi, Grant Road, Mumbai-400007</p>
        <p class="text-center p-0 m-0 f-p"><a class="navbar-brand call-sec" href="tel:+9102250550038"><img alt="logo" src="assets/images/callhover.svg" class="img-fluid call" />022-5055-0038</a></p>
        <p class="text-center footer-p">“Aaradhya Avaan” comprises of 2 (two) Sale Towers namely Tower A and Tower B and
            1 (one) Rehab-Cum-Sale Tower namely Tower C; all being part of “Aaradhya Avaan”, Project is jointly
            developed by Shreepati Skies (R R Chaturvedi) (“Promoter 1”) and Man Vastucon LLP (“Promoter 2”)
            (collectively “Promoters”) via MahaRERA registration no. P51900048675. The details of the said Project are
            available on the website of MahaRERA at https://maharera.mahaonline.gov.in under registered projects. All
            Brochures/Leaflets/Pamphlets/ads/ walk through presentations/ master plan/layout plan or any other document
            including photographs, images, surrounding views as shown in the renders/presentations, designs, plans,
            specifications, layout, height, dimensions, facilities, vegetation, features, furniture & fixtures,
            amenities and communication, are merely an artistic impression and imagination and may vary to actual
            project on site. The actual and physical features, amenities and facilities in the said Project or the
            flat/unit would be in accordance with plans and specifications approved by the competent authorities. The
            said Project is mortgaged in favour of IDBI Trusteeship Services Limited acting as Security Trustee for
            IndusInd Bank Limited (‘the Lender’). No Objection Certificate from the Security Trustee/Lender will be
            provided for sale of flat/unit in the said Project, if required. T&C Apply.</p>
        <p class="text-center footer-p">Aaradhya Avaan © 2024. All Rights Reserved. | Privacy-Policy | <a class="sitemap-link" href="../sitemap.xml" target="_blank">Sitemap</a></p>
        <div class="d-flex gap-2 align-items-center justify-content-center">
            <div class="">
                <img src="assets/images/footerimg1.png" class="w-100">
            </div>
            <div class="">
                <img src="assets/images/footerimg2.webp" class="w-100">
            </div>
        </div>
        <div class="col-md-12 mx-auto text-center s-l">
            <img src="assets/images/footershreepatilogo.webp" class="img-fluid">
        </div>
    </div>
</footer>
<!-- Footer Section End -->
<!-- Call button start -->
<!-- <a href="tel:123-456-7890">
    <button class="btn scroll2 smooth-anim" id="scroll2" style="">
    <img src="assets/images/call.svg" class="svgcallicon showcall">
    <img src="assets/images/callhover.svg" class="svgcallicon hidecall">
   
    <p class="hover-show">Know More</p>
    </button>
</a> -->
<!-- Call button end -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
</script>
<!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
    integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"
    integrity="sha512-fD9DI5bZwQxOi7MhYWnnNPlvXdp/2Pj3XSTRrFs5FQa4mizyGLnJcN6tuvUS6LbmgN1ut+XGSABKvjN0H6Aoow=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"
    integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.6/owl.carousel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
    integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
    crossorigin="anonymous"></script>

<script type="text/javascript" src="assets/js/intlTelInput.js"></script>
<script type="text/javascript" src="assets/js/scripts.js"></script>
<script type="text/javascript" src="assets/js/utm_code.js"></script>
<script type="text/javascript" src="assets/js/code.js"></script>


<!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script> -->


</body>

</html>