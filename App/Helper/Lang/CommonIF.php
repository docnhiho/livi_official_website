<?php
namespace App\Helper\Lang;
interface CommonIF{
    public function menuHome(): string;
    public function menuService(): string;
    public function menuTechnology(): string;
    public function menuRecruitment(): string;
    public function menuContact(): string;
    public function subMenuAIParking(): string;
    public function subMenuELP(): string;
    public function subMenuXtalab(): string;
    public function subMenuBlog(): string;
    public function subMenuYoutube(): string;
    public function footerAddress(): string;
    public function footerBusiness(): string;
    public function footerRepresentative(): string;
    public function footerPhoneNumber(): string;
    public function footerAddressContent(): string;
    public function footerBusinessContent(): string;
    public function footerRepresentativeContent(): string;
    public function footerPhoneNumberContent(): string;
    public function footerAboutUs(): string;
    public function footerTermsOfUse(): string;
    public function footerPrivacyPolicy(): string;
    public function footerContactFormName(): string;
    public function footerContactFormEmail(): string;
    public function footerContactFormContent(): string;
    public function sendBtn(): string;
    public function loginBtn(): string;
    public function loginHover(): string;
    public function profileBtn(): string;
    public function managerBtn(): string;
    public function logoutBtn(): string;
    public function notFound(): string;
    public function notFoundBackHome(): string;
}