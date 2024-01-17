(function ($) {
    var login = function () {
        var self = this;
        this.ajaxUtil = new ajaxCaller();

        this.forgetPasswordSend = function(){
            var email = $('.login-forgetPassword-data').val();
            if (email == ''){
                addDialog('An error has occurred!', 'Please enter the email associated with your account.');
                return false;
            }
            this.ajaxUtil
                .reset()
                .setUrl('UserAPI/addResetPass')
                .setMethod('POST')
                .setData({
                    email: email
                })
                .setBeforeSend(function(){
                    $('#login-forgetPassword-form').text('Processing, please wait...');
                })
                .setSuccess(function(result){
                    result = JSON.parse(result);
                    if (result.status == 'NG'){
                        $('#login-forgetPassword-form').html(result.data.errors.join('<br>'));
                    } else {
                        $('#login-forgetPassword-form').text('Password reset information has been sent successfully, please check your email and follow the instructions.');
                    }
                })
                .ajaxCall();
        }

        // catch event
        $('.login-forgetPassword').click(function () {
            addDialog("Forget password", ""
                    + "<div id='login-forgetPassword-form'>"
                    + "    <p class='margin-bottom-3'>Enter email:</p>"
                    + "    <input type='email' class='login-forgetPassword-data'>"
                    + "    <button type='button' class='btn float-right margin-vertical-3' id='login-forgetPassword-btn-send'>Next</button>"
                    + "</div>");
            $("#login-forgetPassword-btn-send").click(function(){
                self.forgetPasswordSend();
            });
        });


        // event login
        $('.login-page .login-mainContent .login-btn').click(function () {
            var username = $('#login-page-username').val();
            var password = $('#login-page-password').val();
            $.ajax({
                url: 'user/apiLogin',
                method: 'POST',
                data: {
                    username: username,
                    password: password
                },
                error: function () {
                    addDialog('An error has occurred!', 'Please try again later.');
                },
                success: function (result) {
                    result = JSON.parse(result);

                    if (result.status === "NG") {
                        var errorArray = [];
                        if (typeof (result.data.errors.dbError) !== "undefined") {
                            for (var i = 0; i < result.data.errors.dbError.length; i++) {
                                errorArray.push(result.data.errors.dbError[i]);
                            }
                        }
                        if (typeof (result.data.errors.usernameOrPassword) !== "undefined") {

                            for (var i = 0; i < result.data.errors.usernameOrPassword.length; i++) {
                                errorArray.push(result.data.errors.usernameOrPassword[i]);
                            }
                        }
                        addDialog('An error has occurred!', errorArray.join("<br>"));
                    } else {
                        window.location.href = "";
                    }
                }
            });
        });
    };
    $(document).ready(function () {
        new login();
    });
})($);