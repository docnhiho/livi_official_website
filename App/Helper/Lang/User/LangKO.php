<?php
namespace App\Helper\Lang\User;
class LangKO implements \App\Helper\Lang\UserIF {
    public function logIn(): string
    {
        return "로그인";
    }
    public function logInTitle(): string
    {
        return "당신의 계정에 로그인하세요";
    }

    public function logInUsername(): string
    {
        return "사용자 이름을 입력하세요";
    }

    public function logInPassword(): string
    {
        return "비밀번호를 입력하세요";
    }

    public function logInForgetPwBtn(): string
    {
        return "비밀번호를 잊으 셨나요";
    }

    public function logInTransRegisterTitle(): string
    {
        return "계정이 없으시다면, 한 번 클릭하여 새 계정을 등록하세요.";
    }

    public function register(): string
    {
        return "등록하세요.";
    }

    public function registerStep1(): string
    {
        return "계정 정보";
    }

    public function registerStep2(): string
    {
        return "개인 정보";
    }

    public function registerStep3(): string
    {
        return "인증";
    }

    public function registerGreeting1(): string
    {
        return "라이트비전에 오신 것을 환영합니다.";
    }

    public function registerGreeting2(): string
    {
        return "아래 정보를 입력해주세요.";
    }

    public function registerGreeting3(): string
    {
        return "이미 계정이 있는 경우, 제발 ";
    }

    public function registerGreeting4(): string
    {
        return "여기에서 로그인하세요.";
    }

    public function registerUsername(): string
    {
        return "사용자 이름 ";
    }

    public function registerPassword(): string
    {
        return "비밀번호 ";
    }

    public function registerRepeatPw(): string
    {
        return "비밀번호 재입력 ";
    }

    public function fullName(): string
    {
        return "전체 이름";
    }

    public function gender(): string
    {
        return "성별";
    }

    public function genderF(): string
    {
        return "여성";
    }

    public function genderM(): string
    {
        return "남성";
    }

    public function birthday(): string
    {
        return "생일";
    }

    public function phoneNumber(): string
    {
        return "전화번호";
    }

    public function emailUser(): string
    {
        return "이메일";
    }

    public function addressUser(): string
    {
        return "주소";
    }

    public function registerCaptchaPreface(): string
    {
        return "회원 가입 프로세스를 완료하려면 인증 코드를 올바르게 입력하고 이용 약관에 동의하세요.";
    }

    public function registerCaptchaPlaceholder(): string
    {
        return "인증 코드를 입력하세요";
    }

    public function registerAcceptCondition(): string
    {
        return "읽었으며 이에 동의합니다 ";
    }

    public function registerCondition(): string
    {
        return "이용약관";
    }

    public function registerCancelBtn(): string
    {
        return "이전";
    }

    public function registerNextBtn(): string
    {
        return "다음";
    }

    public function profilePublicPage(): string
    {
        return "공개 프로필 페이지";
    }

    public function profileRole(): string
    {
        return "역할";
    }

    public function participationTime(): string
    {
        return "참여 시간";
    }

    public function profileEdit(): string
    {
        return "프로필 편집";
    }

    public function profileChangeThePw(): string
    {
        return "비밀번호 변경";
    }

    public function profileOldPw(): string
    {
        return "기존 비밀번호";
    }

    public function profileNewPw(): string
    {
        return "새 비밀번호";
    }

    public function profileUpdateBtn(): string
    {
        return "업데이트";
    }

    public function publicPageLastAccessTime(): string
    {
        return "최종 접속 시간";
    }
    public function ProfileNotFound1(): string
    {
        return "공개 회원 정보를 찾을 수 없습니다.";
    }

    public function ProfileNotFound2(): string
    {
        return "URL 정보가 올바르지 않거나 사용자가 공개 모드를 해제했을 수 있습니다.";
    }

    public function ProfileNotFound3(): string
    {
        return "반품";
    }

    public function ProfileNotFound4(): string
    {
        return "홈페이지";
    }
    public function resetPw(): string
    {
        return "암호를 재설정";
    }

    public function resetPwHi(): string
    {
        return "안녕하세요";
    }

    public function resetPwGreeting1(): string
    {
        return "비밀번호 재설정 정보가 확인되었습니다.";
    }

    public function resetPwGreeting2(): string
    {
        return "계속 사용하려면 새 비밀번호를 만드세요.";
    }

    public function resetPwNewPw(): string
    {
        return "새 비밀번호를 입력하세요";
    }

    public function resetPwNewPwRepeat(): string
    {
        return "비밀번호 반복";
    }

    public function resetPwOKBtn(): string
    {
        return "확인하다";
    }

    public function resetSuccessful(): string
    {
        return "귀하의 비밀번호가 성공적으로 변경되었습니다.";
    }
    public function resetMoveToLogin(): string
    {
        return "로그인 페이지로 이동";
    }
}