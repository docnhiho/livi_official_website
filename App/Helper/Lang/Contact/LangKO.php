<?php
namespace App\Helper\Lang\Contact;
class LangKO implements \App\Helper\Lang\ContactIF {
    public function greeting1(): string
    {
        return "우리는 항상 고객의 말을 듣고 동행합니다.";
    }

    public function greeting2(): string
    {
        return "망설이지 마시고 저희에게 연락하시면 귀하의 문제가 해결될 것입니다.";
    }

    public function nameBranch1(): string
    {
        return "서울 사무실";
    }

    public function addressBranch1(): string
    {
        return "서울특별시 성동구 성수일로12길 20, 802호(성수동2가, 성동안심상가)";
    }

    public function businessNumberBranch1(): string
    {
        return "613-87-01219";
    }

    public function representativeBranch1(): string
    {
        return "정진하";
    }

    public function phoneNumberBranch1(): string
    {
        return "070-8734-7900";
    }

    public function nameBranch2(): string
    {
        return "베트남 사무실";
    }

    public function addressBranch2(): string
    {
        return "호치민시 1구 벤에 네 와드 르 듀안 거리 39번지 mPlaza 1505호.";
    }

    public function businessNumberBranch2(): string
    {
        return "613-87-01219";
    }

    public function representativeBranch2(): string
    {
        return "정진하";
    }

    public function phoneNumberBranch2(): string
    {
        return "070-8734-7900";
    }
}