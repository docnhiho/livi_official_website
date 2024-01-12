(function ($) {
    var login = function () {
        console.log("LogIn start");
        var self = this;
        this.ajaxUtil = new ajaxCaller();

        this.login = function () {
            alert("Dang nhap tai khoan");
        };
        this.forgetPasswordSend = function(){
            var email = $('.login-forgetPassword-data').val();
            if (email == ''){
                addDialog('Tác vụ thất bại', 'Vui lòng nhập vào email liên kết với tài khoản của bạn');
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
                    $('#login-forgetPassword-form').text('Đang xử lý, vui lòng chờ...');
                })
                .setSuccess(function(result){
                    result = JSON.parse(result);
                    if (result.status == 'NG'){
                        $('#login-forgetPassword-form').html(result.data.errors.join('<br>'));
                    } else {
                        $('#login-forgetPassword-form').text('Thông tin đặt lại mật khẩu đã được gửi thành công, vui lòng kiểm tra email và làm theo hướng dẫn');
                    }
                })
                .ajaxCall();
        }

        // catch event
        $('.login-forgetPassword').click(function () {
            addDialog("Quên mật khẩu", ""
                    + "<div id='login-forgetPassword-form'>"
                    + "    <p class='margin-bottom-3'>Nhập email:</p>"
                    + "    <input type='email' class='login-forgetPassword-data'>"
                    + "    <button type='button' class='btn float-right margin-vertical-3' id='login-forgetPassword-btn-send'>Tiếp tục</button>"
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
                    addDialog('Đã có lỗi xảy ra!', 'Vui lòng thực hiện lại sau.');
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
                        addDialog('Đã có lỗi xảy ra!', errorArray.join("<br>"));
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