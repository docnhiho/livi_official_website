<?php
namespace App\Helper\Lang\Common;
class LangKO implements \App\Helper\Lang\CommonIF {

    public function menuHome(): string
    {
        return '홈페이지';
    }

    public function menuService(): string
    {
        return '서비스';
    }

    public function menuTechnology(): string
    {
        return '기술';
    }

    public function menuRecruitment(): string
    {
        return '신병 모집';
    }

    public function menuContact(): string
    {
        return '연락하다';
    }

    public function subMenuAIParking(): string
    {
        return 'AI Parking';
    }

    public function subMenuELP(): string
    {
        return 'ELP';
    }

    public function subMenuXtalab(): string
    {
        return 'Xtalab';
    }

    public function subMenuBlog(): string
    {
        return '블로그';
    }

    public function subMenuYoutube(): string
    {
        return '유튜브';
    }

    public function footerAddress(): string
    {
        return '소재지:';
    }

    public function footerBusiness(): string
    {
        return '사업자등록번호:';
    }

    public function footerRepresentative(): string
    {
        return '대표자:';
    }

    public function footerPhoneNumber(): string
    {
        return '대표번호:';
    }

    public function footerAddressContent(): string
    {
        return '서울특별시 성동구 성수일로12길 20, 802호(성수동2가, 성동안심상가)';
    }

    public function footerBusinessContent(): string
    {
        return '613-87-01219';
    }

    public function footerRepresentativeContent(): string
    {
        return '정진하';
    }

    public function footerPhoneNumberContent(): string
    {
        return '070-8734-7900';
    }


    public function footerAboutUs(): string
    {
        return '회사소개';
    }

    public function footerTermsOfUse(): string
    {
        return '이용약관';
    }

    public function footerPrivacyPolicy(): string
    {
        return '개인정보처리방침';
    }

    public function footerContactFormName(): string
    {
        return '이름';
    }

    public function footerContactFormEmail(): string
    {
        return '이메일';
    }

    public function footerContactFormContent(): string
    {
        return '콘텐츠';
    }

    public function sendBtn(): string
    {
        return '보내다';
    }
    public function loginHover(): string
    {
        return '웹사이트에 로그인하세요';
    }
    public function loginBtn(): string
    {
        return '로그인';
    }
    public function profileBtn(): string
    {
        return '프로필';
    }
    public function managerBtn(): string
    {
        return '관리자';
    }
    public function logoutBtn(): string
    {
        return '로그 아웃';
    }
    public function notFound(): string
    {
        return '찾으시는 페이지가 존재하지 않습니다!';
    }
    public function notFoundBackHome(): string
    {
        return '홈 페이지로 돌아갑니다.';
    }
    public function menuTechnologyLvIntelligence(): string
    {
        return 'LV 인텔리전스';
    }

    public function menuTechnologyIrEngine(): string
    {
        return 'IR 엔진';
    }

    public function menuAddNews(): string
    {
        return '뉴스 추가';
    }

    public function menuBZItems(): string
    {
        return 'BZ 품목';
    }

    public function menuLiviLife(): string
    {
        return 'Livi 라이프';
    }

    public function menuNotice(): string
    {
        return '알아채다';
    }

    public function menuPdfSynthetic(): string
    {
        return 'PDF 합성';
    }
}