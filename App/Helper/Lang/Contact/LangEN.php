<?php
namespace App\Helper\Lang\Contact;
class LangEN implements \App\Helper\Lang\ContactIF {
    public function greeting1(): string
    {
        return "We always listen and accompany our customers.";
    }

    public function greeting2(): string
    {
        return "Don't hesitate, contact us and your problem will disappear.";
    }

    public function nameBranch1(): string
    {
        return "Seoul Office";
    }

    public function addressBranch1(): string
    {
        return "Room 802, 20, Seongsuil-ro 12-gil, Seongdong-gu, Seoul (Seongsu-dong 2-ga, Seongdonsim Shopping Center)";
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
        return "Vietnam Office";
    }

    public function addressBranch2(): string
    {
        return "Unit 1505, mPlaza, 39 Le Duan Street, Ben Nghe Ward, District 1, Ho Chi Minh city.";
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