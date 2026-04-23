$(document).on('click', '.close', function() {
    $('#exampleModalCenter').modal('hide');
});

$(document).on('click', '#myBtnheader, #myBtnheaderleft, #myBtnheaderight, #myBtn, #myBtn11, #myBtnDownload', function() {
    // var width = screen.width;//$('#recaptcha').parent().width();
    // var scale;
    // if (width < 302) {
    //     scale = width / 302;
    // }
    // else if(width< 400){
    //     scale = 0.88; 
    // } 
    // else if(width< 445){
    //     scale =1.04;
    // } 
    // else{
    //     scale = 1.19; 
    // }
    // $('#recaptcha').css('transform', 'scale(' + scale + ')');
    // $('#recaptcha').css('-webkit-transform', 'scale(' + scale + ')');
    // $('#recaptcha').css('transform-origin', '0 0');
    // $('#recaptcha').css('-webkit-transform-origin', '0 0');
    var buttonId = $(this).attr('id');

    document.getElementById("button_name").value = buttonId;
    $('#exampleModalCenter').modal('show');
});

$(function($) {

    var telInput = $('#mobile');
    telInput.intlTelInput({
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.8/js/utils.js',
        initialCountry: 'IN',
        onlyCountries: ["US", "AG", "AI", "AS", "BB", "BM", "BS", "CA", "DM", "DO", "GD", "GU", "JM", "KN", "KY", "LC", "MP", "MS", "PR", "SX", "TC", "TT", "VC", "VG", "VI", "RU", "KZ", "EG", "ZA", "GR", "NL", "BE", "FR", "ES", "HU", "IT", "VA", "RO", "CH", "AT", "GB", "GG", "IM", "JE", "DK", "SE", "NO", "SJ", "PL", "DE", "PE", "MX", "CU", "AR", "BR", "CL", "CO", "VE", "MY", "AU", "CC", "CX", "ID", "PH", "NZ", "SG", "TH", "JP", "KR", "VN", "CN", "TR", "IN", "PK", "AF", "LK", "MM", "IR", "SS", "MA", "EH", "DZ", "TN", "LY", "GM", "SN", "MR", "ML", "GN", "CI", "BF", "NE", "TG", "BJ", "MU", "LR", "SL", "GH", "NG", "TD", "CF", "CM", "CV", "ST", "GQ", "GA", "CG", "CD", "AO", "GW", "IO", "AC", "SC", "SD", "RW", "ET", "SO", "DJ", "KE", "TZ", "UG", "BI", "MZ", "ZM", "MG", "RE", "YT", "ZW", "NA", "MW", "LS", "BW", "SZ", "KM", "SH", "TA", "ER", "AW", "FO", "GL", "GI", "PT", "LU", "IE", "IS", "AL", "MT", "CY", "FI", "AX", "BG", "LT", "LV", "EE", "MD", "AM", "BY", "AD", "MC", "SM", "UA", "RS", "ME", "HR", "SI", "BA", "MK", "CZ", "SK", "LI", "FK", "BZ", "GT", "SV", "HN", "NI", "CR", "PA", "PM", "HT", "GP", "BL", "MF", "BO", "GY", "EC", "GF", "PY", "MQ", "SR", "UY", "CW", "BQ", "TL", "NF", "BN", "NR", "PG", "TO", "SB", "VU", "FJ", "PW", "WF", "CK", "NU", "WS", "KI", "NC", "TV", "PF", "TK", "FM", "MH", "KP", "HK", "MO", "KH", "LA", "BD", "TW", "", "MV", "LB", "JO", "SY", "IQ", "KW", "SA", "YE", "OM", "PS", "AE", "IL", "BH", "QA", "BT", "MN", "NP", "TJ", "TM", "AZ", "GE", "KG", "UZ"],
    });

    var validate = function(input) {
        if ($.trim(input.val())) {
            if (input.intlTelInput("isValidNumber")) {
                return true;
            } else {
                return false;
            }
        }
    };

    jQuery.validator.addMethod("lettersonly", function(value, element) {
        if (value.slice(0, 1) == " ") {
            console.log(value);
            return false;
        } else {
            //console.log(value.slice(0,1));

            return this.optional(element) || /^[a-z ]+$/i.test(value);
        }

    }, "Please enter valid name");

        $("#register-form").validate({
        rules: {
            fname: {
                lettersonly: true
            }
        },
        submitHandler: function (form) {
           
            //var formData = $('#register-form').serialize();
            var name = $('#register-form #name').val();
            var mobile = $('#register-form #mobile').val();
            var email = $('#register-form #email').val();
            var tracker_code = $('#register-form #tracker_code').val();
            var gclid = $('#register-form #gclid').val();
            var country_code = $('.selected-dial-code').html();
            var button_name = $('#register-form #button_name').val();
            const error = [];
            var flag = 0;
            // alert(telInput);
            // alert(validate(telInput));
            if (/[^a-zA-Z \-]/.test(name)) {
                error['name'] = "Enter only alphabets in name";
                flag = 1;
            }
            var emailReg = /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i;
            if (emailReg.test(email) == false) {
                error['email'] = "Enter Valid Email ID";
                flag = 1;
            }
            if (!validate(telInput)) {
                error['mobile'] = "Enter valid contact number";
                flag = 1;
            }
            /*if (grecaptcha.getResponse(0) == "") {
                error['recaptcha'] = "Please Verify Your Captcha";
                flag = 1;
            }*/
            if (flag == 1) {
                var validator = $("#register-form").validate();
                validator.showErrors(error);
                return false;
            }
            var utm_param = "utm_source=" + utm_source + "&utm_medium=" + utm_medium + "&utm_campaign=" + utm_campaign;
            utm = "?utm_source=" + utm_source + "&utm_medium=" + utm_medium + "&utm_campaign=" + utm_campaign;
            var data = "name=" + name + "&country_code=" + country_code + "&mobile=" + mobile + "&email=" + email + "&tracker_code=" + tracker_code + "&gclid=" + gclid + '&' + utm_param;
            ajaxFunctionCall(data, utm, button_name);
        }
    });

    var telInputs = $('#mobiles');
    telInputs.intlTelInput({
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.8/js/utils.js',
        initialCountry: 'IN',
        onlyCountries: ["US", "AG", "AI", "AS", "BB", "BM", "BS", "CA", "DM", "DO", "GD", "GU", "JM", "KN", "KY", "LC", "MP", "MS", "PR", "SX", "TC", "TT", "VC", "VG", "VI", "RU", "KZ", "EG", "ZA", "GR", "NL", "BE", "FR", "ES", "HU", "IT", "VA", "RO", "CH", "AT", "GB", "GG", "IM", "JE", "DK", "SE", "NO", "SJ", "PL", "DE", "PE", "MX", "CU", "AR", "BR", "CL", "CO", "VE", "MY", "AU", "CC", "CX", "ID", "PH", "NZ", "SG", "TH", "JP", "KR", "VN", "CN", "TR", "IN", "PK", "AF", "LK", "MM", "IR", "SS", "MA", "EH", "DZ", "TN", "LY", "GM", "SN", "MR", "ML", "GN", "CI", "BF", "NE", "TG", "BJ", "MU", "LR", "SL", "GH", "NG", "TD", "CF", "CM", "CV", "ST", "GQ", "GA", "CG", "CD", "AO", "GW", "IO", "AC", "SC", "SD", "RW", "ET", "SO", "DJ", "KE", "TZ", "UG", "BI", "MZ", "ZM", "MG", "RE", "YT", "ZW", "NA", "MW", "LS", "BW", "SZ", "KM", "SH", "TA", "ER", "AW", "FO", "GL", "GI", "PT", "LU", "IE", "IS", "AL", "MT", "CY", "FI", "AX", "BG", "LT", "LV", "EE", "MD", "AM", "BY", "AD", "MC", "SM", "UA", "RS", "ME", "HR", "SI", "BA", "MK", "CZ", "SK", "LI", "FK", "BZ", "GT", "SV", "HN", "NI", "CR", "PA", "PM", "HT", "GP", "BL", "MF", "BO", "GY", "EC", "GF", "PY", "MQ", "SR", "UY", "CW", "BQ", "TL", "NF", "BN", "NR", "PG", "TO", "SB", "VU", "FJ", "PW", "WF", "CK", "NU", "WS", "KI", "NC", "TV", "PF", "TK", "FM", "MH", "KP", "HK", "MO", "KH", "LA", "BD", "TW", "", "MV", "LB", "JO", "SY", "IQ", "KW", "SA", "YE", "OM", "PS", "AE", "IL", "BH", "QA", "BT", "MN", "NP", "TJ", "TM", "AZ", "GE", "KG", "UZ"],
    });

 

    $("#register-forms").validate({
        rules: {
            fname: {
                lettersonly: true
            }
        },
        submitHandler: function (form) {
            // alert("work")
            var name = $('#register-forms #names').val();
            var mobile = $('#register-forms #mobiles').val();
            var email = $('#register-forms #emails').val();
            var tracker_code = $('#register-forms #tracker_codes').val();
            var gclid = $('#register-forms #gclids').val();
            var country_code = $('.selected-dial-code').html();
            var button_name = $('#register-forms #button_name').val();
            const error = [];
            var flag = 0;
    
            if (/[^a-zA-Z \-]/.test(name)) {
                error['name'] = "Enter only alphabets in name";
                flag = 1;
            }
            var emailReg = /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i;
            if (emailReg.test(email) == false) {
                error['email'] = "Enter Valid Email ID";
                flag = 1;
            }
            if (!validate(telInputs)) {
                error['mobile'] = "Enter valid contact number";
                flag = 1;
            }
            /*if (grecaptcha.getResponse(1) == "") { // Assuming different recaptcha for different forms
                error['recaptcha'] = "Please Verify Your Captcha";
                flag = 1;
            }*/
            if (flag == 1) {
                var validator = $("#register-forms").validate();
                validator.showErrors(error);
                return false;
            }
            var utm_param = "utm_source=" + utm_source + "&utm_medium=" + utm_medium + "&utm_campaign=" + utm_campaign;
            utm = "?utm_source=" + utm_source + "&utm_medium=" + utm_medium + "&utm_campaign=" + utm_campaign;
            var data = "name=" + name + "&country_code=" + country_code + "&mobile=" + mobile + "&email=" + email + "&tracker_code=" + tracker_code + "&gclid=" + gclid + '&' + utm_param;
            ajaxFunctionCall1(data, utm, button_name);
        }
    });

    function ajaxFunctionCall(data, utm, button_name) {
        $('#register-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: 'src/submit.php',
                type: 'POST',
                data: $('#register-form').serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == "1") {
                        //window.location.href = "https://aaradhyaavaan.com/thankyou.php";
                    } else {
                        $('#allerror').text(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    $('#allerror').text('An error occurred: ' + error);
                }
            });
        });
    }

    function ajaxFunctionCall1(data, utm, button_name) {
        $('#button_names').val(button_name);
        $.ajax({
            url: 'src/submit.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.status == "1") {
                    //window.location.href = "https://aaradhyaavaan.com/thankyou.php";
                } else {
                    $('#allerror').text(response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#allerror').text('An error occurred: ' + error);
            }
        });
    }





});