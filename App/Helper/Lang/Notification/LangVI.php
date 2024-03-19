<?php
namespace App\Helper\Lang\Notification;
class LangVI implements \App\Helper\Lang\NotificationIF {

    public function anErrorOccurred(): string
    {
        return "Đã xảy ra lỗi!";
    }

    public function tryAgainLater(): string
    {
        return "Vui lòng thử lại sau.";
    }

    public function anErrorOccurredFull(): string
    {
        return "Đã xảy ra lỗi, vui lòng thử lại sau!";
    }
    public function userModeGenderMale(): string
    {
        return "Nam";
    }
    public function userModeGenderFemale(): string
    {
        return "Nữ";
    }
    public function userModeRoleMember(): string
    {
        return "Thành viên";
    }

    public function userModeRoleCollaborator(): string
    {
        return "Cộng tác viên";
    }

    public function userModeRoleAdmin(): string
    {
        return "Quản trị viên";
    }
    public function userModeStatusLocked(): string
    {
        return "Bị khóa";
    }
    public function userModeStatusAvailable(): string
    {
        return "Hoạt động";
    }
    public function userModeUsernameExisted(): string
    {
        return "Tên người dùng đã tồn tại";
    }

    public function userModeAccountIncorrect(): string
    {
        return "Tên người dùng hoặc mật khẩu không chính xác";
    }

    public function userModeEmailExisted(): string
    {
        return "Email đã tồn tại";
    }

    public function resetPwEmailNoExist(): string
    {
        return "Không có người dùng nào liên kết với địa chỉ email này";
    }

    public function resetPwRequestBeSentBefore(): string
    {
        return "Thông tin đặt lại mật khẩu đã được tạo trước đó, vui lòng kiểm tra email của bạn lại, hoặc thử lại sau.";
    }

    public function resetPwRequestNotFound(): string
    {
        return "Không tìm thấy thông tin đặt lại mật khẩu!";
    }

    public function resetPwRequestOverTime(): string
    {
        return "Thời gian đặt lại mật khẩu đã hết, vui lòng thử lại sau.";
    }

    public function resetPwIncorrectToken(): string
    {
        return "Mã xác thực không chính xác, vui lòng kiểm tra lại thông tin!";
    }

    public function resetPwUserNotFound(): string
    {
        return "Không tìm thấy thông tin người dùng!";
    }

    public function addForm(): string
    {
        return "Biểu mẫu tạo mới";
    }

    public function editForm(): string
    {
        return "Biểu mẫu chỉnh sửa";
    }

    public function deleteConfirm(): string
    {
        return "Xác nhận xóa";
    }

    public function deletedSuccessfully(): string
    {
        return "Xóa thành công";
    }

    public function addedSuccessfully(): string
    {
        return "Thêm mới thành công";
    }

    public function updatedSuccessfully(): string
    {
        return "Cập nhật thành công";
    }

    public function deleteFailed(): string
    {
        return "Xóa không thành công";
    }

    public function addFailed(): string
    {
        return "Thêm mới không thành công";
    }

    public function updateFailed(): string
    {
        return "Cập nhật không thành công";
    }
    public function userControllerEnterOldPw(): string
    {
        return "Để đổi mật khẩu, vui lòng nhập mật khẩu cũ của bạn";
    }

    public function userControllerOldPwIncorrect(): string
    {
        return "Mật khẩu cũ không chính xác";
    }

    public function userControllerRepeatPwIncorrect(): string
    {
        return "Mật khẩu lặp lại không chính xác.";
    }

    public function userControllerLoginToUpdateAvatar(): string
    {
        return "Vui lòng đăng nhập để cập nhật hình đại diện của bạn";
    }

    public function userAPIInfoSentSuccessfully(): string
    {
        return "Thông tin đã được gửi thành công.";
    }

    public function userAPIUnableToSendInfo(): string
    {
        return "Không thể gửi thông tin";
    }

    public function userAPIUnableToSendAuthenticationInfo(): string
    {
        return "Không thể gửi thông tin xác thực";
    }
    public function registeredSuccessful(): string
    {
        return "Đăng ký tài khoản thành công";
    }

    public function registerFailed(): string
    {
        return "Đăng ký tài khoản không thành công!";
    }

    public function securityIncorrect(): string
    {
        return "Mã bảo mật không chính xác!";
    }

    public function loggedInSuccessful(): string
    {
        return "Đăng nhập tài khoản thành công";
    }

    public function logInFailed(): string
    {
        return "Đăng nhập tài khoản thất bại!";
    }
}