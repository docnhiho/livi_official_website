<?php
namespace App\Helper\Lang\Notification;
class LangKO implements \App\Helper\Lang\NotificationIF {

    public function anErrorOccurred(): string
    {
        return "오류가 발생했습니다!";
    }

    public function tryAgainLater(): string
    {
        return "나중에 다시 시도해주세요.";
    }

    public function anErrorOccurredFull(): string
    {
        return "오류가 발생했습니다. 나중에 다시 시도해주세요!";
    }
    public function userModeGenderMale(): string
    {
        return "남성";
    }
    public function userModeGenderFemale(): string
    {
        return "여성";
    }
    public function userModeRoleMember(): string
    {
        return "회원";
    }

    public function userModeRoleCollaborator(): string
    {
        return "협력자";
    }

    public function userModeRoleAdmin(): string
    {
        return "관리자";
    }
    public function userModeStatusLocked(): string
    {
        return "잠김";
    }
    public function userModeStatusAvailable(): string
    {
        return "사용 가능";
    }
    public function userModeUsernameExisted(): string
    {
        return "사용자 이름이 이미 존재합니다.";
    }

    public function userModeAccountIncorrect(): string
    {
        return "사용자 이름 또는 비밀번호가 잘못되었습니다.";
    }

    public function userModeEmailExisted(): string
    {
        return "이미 해당 이메일이 존재합니다.";
    }

    public function resetPwEmailNoExist(): string
    {
        return "해당 이메일 주소와 관련된 사용자가 없습니다.";
    }

    public function resetPwRequestBeSentBefore(): string
    {
        return "비밀번호 재설정 정보가 이전에 생성되었습니다. 이메일을 다시 확인하거나 나중에 다시 시도하세요.";
    }

    public function resetPwRequestNotFound(): string
    {
        return "비밀번호 재설정 정보를 찾을 수 없습니다!";
    }

    public function resetPwRequestOverTime(): string
    {
        return "비밀번호 재설정 시간이 만료되었습니다. 나중에 다시 시도하세요.";
    }

    public function resetPwIncorrectToken(): string
    {
        return "인증 코드가 잘못되었습니다. 정보를 다시 확인해주세요!";
    }

    public function resetPwUserNotFound(): string
    {
        return "사용자 정보를 찾을 수 없습니다!";
    }

    public function addForm(): string
    {
        return "새로운 생성 양식";
    }

    public function editForm(): string
    {
        return "양식 수정";
    }

    public function deleteConfirm(): string
    {
        return "삭제 확인";
    }

    public function deletedSuccessfully(): string
    {
        return "삭제 성공";
    }

    public function addedSuccessfully(): string
    {
        return "추가 성공";
    }

    public function updatedSuccessfully(): string
    {
        return "업데이트 성공";
    }

    public function deleteFailed(): string
    {
        return "삭제 실패";
    }

    public function addFailed(): string
    {
        return "추가 실패";
    }

    public function updateFailed(): string
    {
        return "업데이트 실패";
    }
    public function userControllerEnterOldPw(): string
    {
        return "비밀번호를 변경하시려면 현재 비밀번호를 입력해주세요.";
    }

    public function userControllerOldPwIncorrect(): string
    {
        return "현재 비밀번호가 올바르지 않습니다.";
    }

    public function userControllerRepeatPwIncorrect(): string
    {
        return "반복된 비밀번호가 올바르지 않습니다.";
    }

    public function userControllerLoginToUpdateAvatar(): string
    {
        return "아바타를 업데이트하려면 로그인하세요.";
    }

    public function userAPIInfoSentSuccessfully(): string
    {
        return "정보가 성공적으로 전송되었습니다.";
    }

    public function userAPIUnableToSendInfo(): string
    {
        return "정보를 보낼 수 없습니다";
    }

    public function userAPIUnableToSendAuthenticationInfo(): string
    {
        return "인증정보를 보낼 수 없습니다";
    }
    public function registeredSuccessful(): string
    {
        return "성공적인 계정 등록";
    }

    public function registerFailed(): string
    {
        return "계정 등록에 실패했습니다!";
    }

    public function securityIncorrect(): string
    {
        return "보안 코드가 잘못되었습니다!";
    }

    public function loggedInSuccessful(): string
    {
        return "귀하의 계정에 성공적으로 로그인하십시오";
    }

    public function logInFailed(): string
    {
        return "계정 로그인 실패!";
    }
}