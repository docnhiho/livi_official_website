<?php
namespace App\Helper\Lang;
interface HomeIF{
    public function mission(): string;
    public function missionTitle(): string;
    public function missionContent1(): string;
    public function missionContent2(): string;
    public function missionContent3(): string;
    public function aiParking(): string;
    public function aiParkingContent1(): string;
    public function aiParkingContent2(): string;
    public function aiParkingContent3(): string;
    public function elp(): string;
    public function elpContent1(): string;
    public function elpContent2(): string;
    public function elpContent3(): string;
    public function xtalab(): string;
    public function xtalabContent1(): string;
    public function xtalabContent2(): string;
    public function readMore(): string;
    public function achieved(): string;
    public function achievedItem1Sentence1(): string;
    public function achievedItem1Sentence2(): string;
    public function achievedItem1Sentence3(): string;
    public function achievedItem2Sentence1(): string;
    public function achievedItem2Sentence2(): string;
    public function achievedItem2Sentence3(): string;
    public function coreValue(): string;
    public function coreValueContent1(): string;
    public function coreValueContent2(): string;
    public function coreValueContent3(): string;
    public function coreValueContent4(): string;
    public function coreValueContent5(): string;
    public function partner(): string;
}