<?php
namespace App\Helper\Lang\User;
class LangVI implements \App\Helper\Lang\UserIF {
    public function logIn(): string
    {
        return "Đăng nhập";
    }
    public function logInTitle(): string
    {
        return "Đăng nhập vào tài khoản của bạn";
    }

    public function logInUsername(): string
    {
        return "Nhập tên đăng nhập của bạn";
    }

    public function logInPassword(): string
    {
        return "Nhập mật khẩu của bạn";
    }

    public function logInForgetPwBtn(): string
    {
        return "Quên mật khẩu";
    }

    public function logInTransRegisterTitle(): string
    {
        return "Nếu bạn chưa có tài khoản, đăng ký một tài khoản mới chỉ trong một cú nhấp chuột";
    }

    public function register(): string
    {
        return "Đăng ký";
    }

    public function registerStep1(): string
    {
        return "Thông tin tài khoản";
    }

    public function registerStep2(): string
    {
        return "Thông tin cá nhân";
    }

    public function registerStep3(): string
    {
        return "Xác thực";
    }

    public function registerGreeting1(): string
    {
        return "Chào mừng bạn đến với LightVision";
    }

    public function registerGreeting2(): string
    {
        return "Vui lòng điền thông tin sau.";
    }

    public function registerGreeting3(): string
    {
        return "Nếu bạn đã có một tài khoản, xin vui lòng ";
    }

    public function registerGreeting4(): string
    {
        return "Đăng nhập tại đây.";
    }

    public function registerUsername(): string
    {
        return "Tên đăng nhập ";
    }

    public function registerPassword(): string
    {
        return "Mật khẩu ";
    }

    public function registerRepeatPw(): string
    {
        return "Nhập lại mật khẩu ";
    }

    public function fullName(): string
    {
        return "Họ và tên";
    }

    public function gender(): string
    {
        return "Giới tính";
    }

    public function genderF(): string
    {
        return "Nữ";
    }

    public function genderM(): string
    {
        return "Nam";
    }

    public function birthday(): string
    {
        return "Ngày sinh";
    }

    public function phoneNumber(): string
    {
        return "Số điện thoại";
    }

    public function emailUser(): string
    {
        return "Email";
    }

    public function addressUser(): string
    {
        return "Địa chỉ";
    }

    public function registerCaptchaPreface(): string
    {
        return "Nhập mã xác thực đúng và đồng ý với các điều khoản sử dụng để hoàn thành quá trình đăng ký thành viên.";
    }

    public function registerCaptchaPlaceholder(): string
    {
        return "Nhập mã xác thực";
    }

    public function registerAcceptCondition(): string
    {
        return "Tôi đã đọc và đồng ý với ";
    }

    public function registerCondition(): string
    {
        return "các điều khoản sử dụng";
    }

    public function registerCancelBtn(): string
    {
        return "Quay lại";
    }

    public function registerNextBtn(): string
    {
        return "Kế tiếp";
    }

    public function profilePublicPage(): string
    {
        return "Trang hồ sơ công khai";
    }

    public function profileRole(): string
    {
        return "Vai trò";
    }

    public function participationTime(): string
    {
        return "Thời gian tham gia";
    }

    public function profileEdit(): string
    {
        return "Chỉnh sửa hồ sơ";
    }

    public function profileChangeThePw(): string
    {
        return "Thay đổi mật khẩu";
    }

    public function profileOldPw(): string
    {
        return "Mật khẩu cũ";
    }

    public function profileNewPw(): string
    {
        return "Mật khẩu mới";
    }

    public function profileUpdateBtn(): string
    {
        return "Cập nhật";
    }

    public function publicPageLastAccessTime(): string
    {
        return "Thời gian truy cập cuối cùng";
    }
    public function ProfileNotFound1(): string
    {
        return "Không tìm thấy thông tin thành viên công khai.";
    }

    public function ProfileNotFound2(): string
    {
        return "Có thể thông tin đường dẫn URL là không chính xác, hoặc người dùng đã tắt chế độ công khai.";
    }

    public function ProfileNotFound3(): string
    {
        return "Trở về";
    }

    public function ProfileNotFound4(): string
    {
        return "Trang chủ";
    }
    public function resetPw(): string
    {
        return "Đặt lại mật khẩu";
    }

    public function resetPwHi(): string
    {
        return "Xin chào";
    }

    public function resetPwGreeting1(): string
    {
        return "Thông tin đặt lại mật khẩu của bạn đã được xác nhận.";
    }

    public function resetPwGreeting2(): string
    {
        return "Bạn có thể tạo mật khẩu mới để tiếp tục sử dụng.";
    }

    public function resetPwNewPw(): string
    {
        return "Nhập mật khẩu mới của bạn";
    }

    public function resetPwNewPwRepeat(): string
    {
        return "Lặp lại mật khẩu";
    }

    public function resetPwOKBtn(): string
    {
        return "Xác nhận";
    }

    public function resetSuccessful(): string
    {
        return "Mật khẩu của bạn đã được thay đổi thành công.";
    }
    public function resetMoveToLogin(): string
    {
        return "Đi đến trang đăng nhập";
    }
}