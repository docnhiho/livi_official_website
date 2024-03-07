<?php
namespace App\Helper\Lang\Contact;
class LangVI implements \App\Helper\Lang\ContactIF {
    public function greeting1(): string
    {
        return "Chúng tôi luôn lắng nghe và đồng hành cùng khách hàng.";
    }

    public function greeting2(): string
    {
        return "Đừng ngần ngại, liên hệ với chúng tôi và vấn đề của bạn sẽ được giải quyết.";
    }

    public function nameBranch1(): string
    {
        return "Văn phòng tại Seoul";
    }

    public function addressBranch1(): string
    {
        return "Phòng 802, 20, Seongsuil-ro 12-gil, Quận Seongdong, Seoul (Trung tâm Mua sắm Seongdonsim, Seongsu-dong 2-ga)";
    }

    public function businessNumberBranch1(): string
    {
        return "613-87-01219";
    }

    public function representativeBranch1(): string
    {
        return "Jinha Jeong";
    }

    public function phoneNumberBranch1(): string
    {
        return "070-8734-7900";
    }

    public function nameBranch2(): string
    {
        return "Văn phòng tại Việt Nam";
    }

    public function addressBranch2(): string
    {
        return "Đơn vị 1505, mPlaza, 39 Đường Lê Duẩn, Phường Bến Nghé, Quận 1, Thành phố Hồ Chí Minh.";
    }

    public function businessNumberBranch2(): string
    {
        return "613-87-01219";
    }

    public function representativeBranch2(): string
    {
        return "Jinha Jeong";
    }

    public function phoneNumberBranch2(): string
    {
        return "070-8734-7900";
    }
}