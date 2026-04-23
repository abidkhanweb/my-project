<!--Common JS-->
<?php require_once $alljs; ?>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<!--Common JS-->


<script>
	<?php if ($page == "home") { ?>

		const input1 = document.querySelector("#inquiry1-phone");
		window.intlTelInput(input1, {
			initialCountry: "in",
			utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
			hiddenInput: function(telInputName) {
				return {
					phone: "phone_full",
					country: "country_code",
					countrycode: "code"
				};
			}
		});

		const input2 = document.querySelector("#inquiry-phone");
		window.intlTelInput(input2, {
			initialCountry: "in",
			utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
			hiddenInput: function(telInputName) {
				return {
					phone: "phone_full",
					country: "country_code",
					countrycode: "code"
				};
			}
		});


		new Splide('#main-slider', {
			gap: '0',
			type: 'loop',
			autoplay: true,
			perPage: 1,
			pagination: false,
		}).mount();

		new Splide('#indulge-slider', {
			gap: '30px',
			type: 'loop',
			autoplay: true,
			perPage: 1,
			arrows: false,
			pagination: false,
		}).mount();

		new Splide('#story-slider', {
			gap: '30px',
			type: 'loop',
			autoplay: true,
			perPage: 1,
			pagination: false,
		}).mount();

		new Splide('#tropical-tab1-slider', {
			gap: '30px',
			type: 'loop',
			perPage: 1,
			pagination: false,
		}).mount();

		new Splide('#gallery-slider', {
			gap: '30px',
			type: 'loop',
			autoplay: true,
			perPage: 2,
			pagination: false,
			padding: {
				right: '250px',
			},
			breakpoints: {
				1024: {
					perPage: 1,
				},
				768: {
					perPage: 1,
					padding: {
						right: 'unset',
					},
				}
			}
		}).mount();

	<?php } ?>

	function openTab(evt, tabName, sectionClass) {
		let i, x, tablinks;

		let sections = document.querySelectorAll("." + sectionClass);

		sections.forEach(function(section) {
			x = section.querySelectorAll(".content-tab");
			for (i = 0; i < x.length; i++) {
				x[i].style.display = "none";
			}
			tablinks = section.querySelectorAll(".tab");

			for (i = 0; i < tablinks.length; i++) {
				tablinks[i].classList.remove("is-active");
			}

			let selectedTab = section.querySelector("#" + tabName);
			if (selectedTab) {
				selectedTab.style.display = "block";
			}

			evt.currentTarget.classList.add("is-active");
		});

		new Splide('#tropical-tab2-slider', {
			gap: '30px',
			type: 'loop',
			perPage: 1,
			pagination: false,
		}).mount();
	}


	/**Menu Toggle**/
	<?php if ($page != "home" && $page != "thankyou") { ?>
		let body = document.querySelector('body')
		let toggle = document.querySelector('#menu-trigger')
		toggle.addEventListener('click', () => {
			body.classList.toggle('insomenu-active')
		}) <?php } ?>

		<?php if ($page == "home") { ?>

			function menuresponsive() {
				var element = document.getElementById("home");
				element.classList.toggle("insomenu-active");
			}

			function menuresponsiveclose() {
				var element = document.getElementById("home");
				element.classList.remove("insomenu-active");
			}
		<?php } ?>

		/**End Menu Toggle**/


		<?php if ($page != "thankyou") { ?>
			/* Back To Top Js Start */
			var scrollToTopBtn = document.querySelector(".scroll-to-top")
			var rootElement = document.documentElement

			function handleScroll() {
				var scrollTotal = rootElement.scrollHeight - rootElement.clientHeight
				if ((rootElement.scrollTop / scrollTotal) > 0.01) {
					scrollToTopBtn.classList.add("showBtn")

				} else {
					scrollToTopBtn.classList.remove("showBtn")
				}
			}

			function scrollToTop() {
				rootElement.scrollTo({
					top: 0,
					behavior: "smooth"
				})
			}
			scrollToTopBtn.addEventListener("click", scrollToTop);
			document.addEventListener("scroll", handleScroll);
			/* Back To Top Js End */
		<?php } ?>

		/***Section Animation***/
		const scrollElements = document.querySelectorAll(".js-scroll");

		const elementInView = (el, dividend = 1) => {
			const elementTop = el.getBoundingClientRect().top;

			return (
				elementTop <=
				(window.innerHeight || document.documentElement.clientHeight) / dividend
			);
		};

		const elementOutofView = (el) => {
			const elementTop = el.getBoundingClientRect().top;

			return (
				elementTop > (window.innerHeight || document.documentElement.clientHeight)
			);
		};

		const displayScrollElement = (element) => {
			element.classList.add("scrolled");
		};

		const hideScrollElement = (element) => {
			element.classList.remove("scrolled");
		};

		const handleScrollAnimation = () => {
			scrollElements.forEach((el) => {
				if (elementInView(el, 1.0)) {
					displayScrollElement(el);
				} else if (elementOutofView(el)) {
					hideScrollElement(el)
				}
			})
		}

		window.addEventListener("scroll", () => {
			handleScrollAnimation();
		});
		/***End Section Animation***/

		/***Form Toggle***/
		let myForm = document.getElementById('inquiry');
		let errors = document.querySelectorAll(".error-msg1");

		function opencForm() {
			var myButtonClasses = document.getElementById("sticky-bottom-form").classList;
			if (myButtonClasses.contains("open")) {
				myButtonClasses.remove("open");
			} else {
				myButtonClasses.add("open");
			}
		}

		function closecForm() {
			var myButtonClasses = document.getElementById("sticky-bottom-form").classList;
			if (myButtonClasses.contains("open")) {
				myButtonClasses.remove("open");
			} else {
				myButtonClasses.add("open");
			}
		}

		function openForm(formtyp) {
			const body = document.querySelector('html');
			body.classList.add('is-active');
			var myButtonClasses = document.getElementById("register-modal").classList;
			var formtype = document.getElementById("formtype");
			if (myButtonClasses.contains("is-active")) {
				myButtonClasses.remove("is-active");
				formtype.value = '';
				if (formtype.value == "brochure") {
					document.getElementById("leadmodaltitle").innerHTML = "Request a Callback";
				} else {
					document.getElementById("leadmodaltitle").innerHTML = "Request a Callback";
				}
			} else {
				myButtonClasses.add("is-active");
				formtype.value = formtyp;
				if (formtype.value == "brochure") {
					document.getElementById("leadmodaltitle").innerHTML = "Request a Callback";
				} else {
					document.getElementById("leadmodaltitle").innerHTML = "Request a Callback";
				}
			}
		}

		function closeForm() {
			const body = document.querySelector('html');
			body.classList.remove('is-active');
			var myButtonClasses = document.getElementById("register-modal").classList;
			if (myButtonClasses.contains("is-active")) {
				myButtonClasses.remove("is-active");
			} else {
				myButtonClasses.add("is-active");
			}

			document.getElementById('inquiry-submit').disabled = false;

			myForm.reset();

			errors.forEach(e => {
				e.textContent = '';
			})
		}
		/***End Form Toggle***/

		/**Modal**/
		function closeModel(modelid) {
			let model = document.querySelector('#' + modelid);
			model.classList.remove('is-active');
			let html = document.querySelector('html');
			html.classList.remove('is-active-1');
		}

		function openModel(modelid) {
			let model = document.querySelector('#' + modelid);
			model.classList.add('is-active');
			let html = document.querySelector('html');
			html.classList.add('is-active-1');
		}

		<?php if ($page == "home") { ?>
			// setTimeout(function() {
			// 	var element = document.getElementById("register-modal");
			// 	element.classList.add("is-active");
			// 	const body = document.querySelector('html');
			// 	body.classList.add('is-active');
			// }, 7000);
		<?php } ?>
		/**End Modal**/
</script>


<script type="text/javascript">
	/*Form Validation */
	function alphanumeric(data) {
		let letters = /^[0-9a-zA-Z]+$/;
		if (letters.test(data)) {
			return true;
		}
		return false;
	}

	function checkname(name) {
		let input = document.getElementById(name).value;
		let res = /^[a-zA-Z ]*$/.test(input);
		return !(res);
	}

	function setMsgID(ele, msg) {
		document.getElementById(ele).textContent = msg;
	}

	function validateEmail(data) {
		let testData = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
		if (testData.test(data)) {
			return true;
		}
		return false;
	}

// 	function phonenumber(inputtxt) {
// 		let newstar = inputtxt.replace(" ", "");
// 		if (typeof newstar != "string") return false
// 		return !isNaN(newstar) && !isNaN(parseFloat(newstar))
// 	}
	
		function phonenumber(inputtxt) {
		let newstar = inputtxt.replace(/\s/g, "");
		if (typeof newstar !== "string" || newstar.length < 10) {
			return false;
		}
		return !isNaN(newstar) && !isNaN(parseFloat(newstar));
	}

	function getvalue(obj, val) {
		console.log(obj + "--" + val);
		if (val == "") {
			console.log("if");
			setMsgID(obj + "formerror-5", "Enter Valid Captcha Code.");
			document.getElementById(obj + '-submit').disabled = true;
		} else {
			if (document.getElementById(obj + '-captcha').value != document.getElementById(obj + '-query_result').value) {
				console.log("if-else-if");
				setMsgID(obj + "formerror-5", "Enter Valid Captcha.");
				document.getElementById(obj + '-submit').disabled = true;
			} else {
				console.log("if-else-else");
				document.getElementById(obj + '-submit').disabled = false;
				setMsgID(obj + "formerror-5", "");
			}
		}
	}

	function disableButton() {
		document.getElementById('inquiry-submit').disabled = true;
		document.getElementById('inquiry-submit').innerHTML = 'Submitting...';
		document.getElementById('inquiry1-submit').disabled = true;
		document.getElementById('inquiry1-submit').innerHTML = 'Submitting...';
	}

	function validateInquiryForm(obj) {
		let inp = 0;

		// if (document.getElementById(obj + '-fname').value == "") {
		// 	setMsgID(obj + "formerror-1", "Enter Valid First Name.");
		// 	inp = 1;
		// } else if (checkname(obj + '-fname')) {
		// 	setMsgID(obj + "formerror-1", "Numeric Name Not Allowed.");
		// 	inp = 1;
		// } else if (document.getElementById(obj + '-fname').value.includes(" ")) {
		// 	setMsgID(obj + "formerror-1", "Spaces are not allowed.");
		// 	inp = 1;
		// } else {
		// 	setMsgID(obj + "formerror-1", "");
		// }

		// Full Name Validation Start

		if (document.getElementById(obj + '-fname').value === "") {
			setMsgID(obj + "formerror-1", "Enter Valid Full Name.");
			inp = 1;
		} else if (checkname(obj + '-fname')) {
			setMsgID(obj + "formerror-1", "Numeric Name Not Allowed.");
			inp = 1;
		} else if (document.getElementById(obj + '-fname').value.charAt(0) === " ") {
			setMsgID(obj + "formerror-1", "First character is not a space.");
			inp = 1;
		} else {
			setMsgID(obj + "formerror-1", "");
		}

		// Full Name Validation End

		// if (document.getElementById(obj + '-lname').value == "") {
		// 	setMsgID(obj + "formerror-2", "Enter Valid Last Name.");
		// 	inp = 1;
		// } else if (checkname(obj + '-lname')) {
		// 	setMsgID(obj + "formerror-2", "Numeric Name Not Allowed.");
		// 	inp = 1;
		// } else if (document.getElementById(obj + '-lname').value.includes(" ")) {
		// 	setMsgID(obj + "formerror-2", "Spaces are not allowed.");
		// 	inp = 1;
		// } else {
		// 	setMsgID(obj + "formerror-2", "");
		// }


		if (!phonenumber(document.getElementById(obj + '-phone').value)) {
			setMsgID(obj + "formerror-3", "Enter Valid Mobile Number.");
			inp = 1;
		} else {
			setMsgID(obj + "formerror-3", "");
		}

		if (!validateEmail(document.getElementById(obj + '-email').value)) {
			setMsgID(obj + "formerror-4", "Enter Valid Email Address.");
			inp = 1;
		} else {
			setMsgID(obj + "formerror-4", "");
		}
		<?php if ($captcha) { ?>
			if (document.getElementById(obj + '-captcha').value == "") {
				setMsgID(obj + "formerror-5", "Enter Valid Captcha Code.");
				inp = 1;
			} else {
				if (document.getElementById(obj + '-captcha').value != document.getElementById(obj + '-query_result').value) {
					setMsgID(obj + "formerror-5", "Enter Valid Captcha.");
					inp = 1;
				} else {
					setMsgID(obj + "formerror-5", "");
				}
			}
		<?php } ?>
		if (inp == 1) {
			document.getElementById(obj + '-submit').disabled = true;
			inp = false;
		} else {
			document.getElementById(obj + '-submit').disabled = false;
			inp = true;
		}
		return inp;
	}

	<?php if ($page == "home") { ?>

		document.getElementById('inquiry-submit').onclick = function() {
			validateInquiryForm('inquiry');
		};
		document.getElementById('inquiry-fname').oninput = function() {
			validateInquiryForm('inquiry');
		};
		// document.getElementById('inquiry-lname').oninput = function() {
		// 	validateInquiryForm('inquiry');
		// };
		document.getElementById('inquiry-phone').oninput = function() {
			validateInquiryForm('inquiry');
		};
		document.getElementById('inquiry-email').oninput = function() {
			validateInquiryForm('inquiry');
		};

		document.getElementById('inquiry1-submit').onclick = function() {
			validateInquiryForm('inquiry1');
		};
		document.getElementById('inquiry1-fname').oninput = function() {
			validateInquiryForm('inquiry1');
		};
		// document.getElementById('inquiry1-lname').oninput = function() {
		// 	validateInquiryForm('inquiry1');
		// };
		document.getElementById('inquiry1-phone').oninput = function() {
			validateInquiryForm('inquiry1');
		};
		document.getElementById('inquiry1-email').oninput = function() {
			validateInquiryForm('inquiry1');
		};

	<?php } ?>
</script>

<script>
	var lastScrollTop = 0;
	var lastScrollBottom = 0;

	window.addEventListener(
		"scroll",
		function() {
			var st = window.pageYOffset || document.documentElement.scrollTop;

			if (st > 105 || st > 105) {

				document.getElementById("header").classList.add("sticky");
			} else {

				document.getElementById("header").classList.remove("sticky");
			}
			lastScrollTop = st <= 0 ? 0 : st; // For Mobile or negative scrolling
		},
		false
	);
</script>