(function ($) {
    var register = function () {
        var self = this;
        var notificationData = {
            "ko": {
                "enterUsername": "사용자 이름을 입력해주세요!",
                "longUsername" : "사용자 이름이 너무 깁니다!",
                "enterPw" : "비밀번호를 입력해주세요!",
                "longPw" : "비밀번호가 너무 깁니다!",
                "notMatchPw" : "비밀번호와 반복 비밀번호가 일치하지 않습니다!",
                "longFName" : "이름이 너무 깁니다!",
                "invalidPhone" : "유효하지 않은 전화 번호!",
                "longEmail" : "이메일이 너무 깁니다!",
                "longAddress" : "주소가 너무 깁니다!",
                "registrationFailed" : "등록 실패!",
                "agreeTerms" : "이용약관에 동의해주세요.",
                "hasError" : "오류가 발생했습니다!",
                "tryAgain" : "나중에 다시 시도 해주십시오."
            },
            "en": {
                "enterUsername": "Please enter your username!",
                "longUsername" : "Username is too long!",
                "enterPw" : "Please enter your password!",
                "longPw" : "Password is too long!",
                "notMatchPw" : "Password and repeat password do not match!",
                "longFName" : "Full name is too long!",
                "invalidPhone" : "Invalid phone number!",
                "longEmail" : "Email is too long!",
                "longAddress" : "Address is too long!",
                "registrationFailed" : "Registration failed!",
                "agreeTerms" : "Please agree to the terms of use.",
                "hasError" : "An error has occurred!",
                "tryAgain" : "Please try again later."
            },
            "vi": {
                "enterUsername": "Vui lòng nhập tên đăng nhập của bạn!",
                "longUsername" : "Tên đăng nhập quá dài!",
                "enterPw" : "Vui lòng nhập mật khẩu của bạn!",
                "longPw" : "Mật khẩu quá dài!",
                "notMatchPw" : "Mật khẩu và mật khẩu lập lại không trùng khớp!",
                "longFName" : "Họ và tên quá dài!",
                "invalidPhone" : "Số điện thoại không hợp lệ!",
                "longEmail" : "Email quá dài!",
                "longAddress" : "Địa chỉ quá dài!",
                "registrationFailed" : "Đăng ký không thành công!",
                "agreeTerms" : "Vui lòng đồng ý với các điều khoản sử dụng.",
                "hasError" : "Đã có lỗi đã xảy ra!",
                "tryAgain" : "Vui lòng thử lại sau."
            }
        };
        let langSelected = $('#pageSetting').data('lang');
        this.register = function () {
            alert("Dang ky thanh vien");
        };
        this.moveTheNextStep = function (btn) {
            $('.register-fullscreen').removeClass('register-active');
            var current = $('.register-fullscreen.' + $(btn).data("to"));
            current.addClass("register-active");
            $('.register-lineStep').removeClass('step-active');
            var current = $('.register-lineStep.' + $(btn).data("to"));
            current.addClass("step-active");
        };
        $('.register-form .register-cancel-btn').click(function () {
            self.moveTheNextStep(this);
        });
        //event register
        var usernameSelector = $('.register-infoAccount #register-username');
        var passwordSelector = $('.register-infoAccount #register-password');
        var passwordRepeatSelector = $('.register-infoAccount #register-passwordRepeat');
        var fullnameSelector = $('.register-infoUser #register-infoUser-fullname');
        var genderSelector = $('.register-infoUser #register-infoUser-gender');
        var birthdaySelector = $('.register-infoUser #register-infoUser-birthday');
        var phoneSelector = $('.register-infoUser #register-infoUser-phone');
        var emailSelector = $('.register-infoUser #register-infoUser-email');
        var addressSelector = $('.register-infoUser #register-infoUser-address');
        var captchaSelector = $('.register-captcha #register-captcha-value');
        //validation step 1:
        $('.register-form .register-infoAccount .register-continue-btn').click(function () {

            var username = usernameSelector.val();
            var password = passwordSelector.val();
            var passwordRepeat = passwordRepeatSelector.val();
            var checkFlag1 = true;
            usernameSelector.removeClass('error-border');
            $('.register-infoAccount .register-username-error').html("");
            passwordSelector.removeClass('error-border');
            $('.register-infoAccount .register-password-error').html("");
            passwordRepeatSelector.removeClass('error-border');
            $('.register-infoAccount .register-passwordRepeat-error').html("");
            //check username
            if (username === "") {
                usernameSelector.addClass('error-border');
                $('.register-infoAccount .register-username-error').html(notificationData[langSelected]['enterUsername']);
                checkFlag1 = false;
            } else if (username.length > 25) {
                usernameSelector.addClass('error-border');
                $('.register-infoAccount .register-username-error').html(notificationData[langSelected]['longUsername']);
                checkFlag1 = false;
            }

//check password
            if (password === "") {
                passwordSelector.addClass('error-border');
                $('.register-infoAccount .register-password-error').html(notificationData[langSelected]['enterPw']);
                checkFlag1 = false;
            } else if (password.length > 255) {
                passwordSelector.addClass('error-border');
                $('.register-infoAccount .register-password-error').html(notificationData[langSelected]['longPw']);
                checkFlag1 = false;
            }

//check password.repeat
            if (password !== passwordRepeat) {
                passwordSelector.addClass('error-border');
                passwordRepeatSelector.addClass('error-border');
                $('.register-infoAccount .register-passwordRepeat-error').html(notificationData[langSelected]['notMatchPw']);
                checkFlag1 = false;
            }

            if (checkFlag1) {
                self.moveTheNextStep(this);
            }
        });
        //validation step 2:
        $('.register-form .register-infoUser .register-continue-btn').click(function () {
            var fullname = fullnameSelector.val();
            var phone = phoneSelector.val();
            var email = emailSelector.val();
            var address = addressSelector.val();
            var checkFlag2 = true;
            fullnameSelector.removeClass('error-border');
            $('.register-infoUser .register-fullname-error').html("");
            phoneSelector.removeClass('error-border');
            $('.register-infoUser .register-phone-error').html("");
            emailSelector.removeClass('error-border');
            $('.register-infoUser .register-email-error').html("");
            addressSelector.removeClass('error-border');
            $('.register-infoUser .register-address-error').html("");
            if (fullname.length > 255) {
                fullnameSelector.addClass('error-border');
                $('.register-infoUser .register-fullname-error').html(notificationData[langSelected]['longFName']);
                checkFlag2 = false;
            }

            if (phone !== "" && (phone.length < 9 || phone.length > 12)) {
                phoneSelector.addClass('error-border');
                $('.register-infoUser .register-phone-error').html(notificationData[langSelected]['invalidPhone']);
                checkFlag2 = false;
            }

            if (email.length > 255) {
                emailSelector.addClass('error-border');
                $('.register-infoUser .register-email-error').html(notificationData[langSelected]['longEmail']);
                checkFlag2 = false;
            }

            if (address.length > 500) {
                addressSelector.addClass('error-border');
                $('.register-infoUser .register-address-error').html(notificationData[langSelected]['longAddress']);
                checkFlag2 = false;
            }

            if (checkFlag2) {
                self.moveTheNextStep(this);
            }
        });
        //start api

        $('.register-form .register-submit-btn').click(function () {
            var acceptPolicy = $('.register-captcha #register-captcha-checkbox');
            if (acceptPolicy.is(":not(:checked)")) {
                addDialog(notificationData[langSelected]['registrationFailed'], notificationData[langSelected]['agreeTerms']);
            } else {

                var username = usernameSelector.val();
                var password = passwordSelector.val();
                var passwordRepeat = passwordRepeatSelector.val();
                var fullname = fullnameSelector.val();
                var gender = genderSelector.val();
                var birthday = birthdaySelector.val();
                var phone = phoneSelector.val();
                var email = emailSelector.val();
                var address = addressSelector.val();
                var captcha = captchaSelector.val();

                var ajaxUtil = new ajaxCaller();
                ajaxUtil
                    .setUrl('user/apiRegister')
                    .setMethod('POST')
                    .setContentType('application/json')
                    .setData({
                        "captcha": captcha,
                        "username": username,
                        "password": password,
                        "name": fullname,
                        "gender": gender,
                        "birthday": birthday,
                        "phone": phone,
                        "email": email,
                        "address": address
                    })
                    .setError(function () {
                        addDialog(notificationData[langSelected]['hasError'], notificationData[langSelected]['tryAgain']);
                    })
                    .setSuccess(function (result) {
                        result = JSON.parse(result);
                        if (result.status === "NG") {
                            var errorArray = [];
                            if (typeof (result.data.errors.captcha) !== "undefined") {
                                for (var i = 0; i < result.data.errors.captcha.length; i++) {
                                    errorArray.push(result.data.errors.captcha[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_username) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_username.length; i++) {
                                    errorArray.push(result.data.errors.m_username[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_password) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_password.length; i++) {
                                    errorArray.push(result.data.errors.m_password[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_name) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_name.length; i++) {
                                    errorArray.push(result.data.errors.m_name[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_gender) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_gender.length; i++) {
                                    errorArray.push(result.data.errors.m_gender[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_birthday) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_birthday.length; i++) {
                                    errorArray.push(result.data.errors.m_birthday[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_phone) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_phone.length; i++) {
                                    errorArray.push(result.data.errors.m_phone[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_email) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_email.length; i++) {
                                    errorArray.push(result.data.errors.m_email[i]);
                                }
                            }
                            if (typeof (result.data.errors.m_address) !== "undefined") {
                                for (var i = 0; i < result.data.errors.m_address.length; i++) {
                                    errorArray.push(result.data.errors.m_address[i]);
                                }
                            }
                            addDialog(notificationData[langSelected]['hasError'], errorArray.join("<br>"));
                        } else {
                            window.location.href = "/user/login";
                        }
                    })
                    .ajaxCall();
            }
        });
    };
    $(document).ready(function () {
        new register();
    });
})($);
