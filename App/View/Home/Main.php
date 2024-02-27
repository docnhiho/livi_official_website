<?php

namespace App\View\Home;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class Main extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tHome = LangUtil::home();
        echo $this->templateHelper->getFromTemplateFile('home/index.html',[
            'tMission' => $tHome->mission(),
            'tMissionTitle' => $tHome->missionTitle(),
            'tMissionContent1' => $tHome->missionContent1(),
            'tMissionContent2' => $tHome->missionContent2(),
            'tMissionContent3' => $tHome->missionContent3(),
            'tAiParking' => $tHome->aiParking(),
            'tAiParkingContent1' => $tHome->aiParkingContent1(),
            'tAiParkingContent2' => $tHome->aiParkingContent2(),
            'tAiParkingContent3' => $tHome->aiParkingContent3(),
            'tElp' => $tHome->elp(),
            'tElpContent1' => $tHome->elpContent1(),
            'tElpContent2' => $tHome->elpContent2(),
            'tElpContent3' => $tHome->elpContent3(),
            'tXtable' => $tHome->xtalab(),
            'tXtableContent1' => $tHome->xtalabContent1(),
            'tXtableContent2' => $tHome->xtalabContent2(),
            'tReadMore' => $tHome->readMore(),
            'tAchieved' => $tHome->achieved(),
            'tAchieved11' => $tHome->achievedItem1Sentence1(),
            'tAchieved12' => $tHome->achievedItem1Sentence2(),
            'tAchieved13' => $tHome->achievedItem1Sentence3(),
            'tAchieved21' => $tHome->achievedItem2Sentence1(),
            'tAchieved22' => $tHome->achievedItem2Sentence2(),
            'tAchieved23' => $tHome->achievedItem2Sentence3(),
            'tCoreValue' => $tHome->coreValue(),
            'tCoreValueContent1' => $tHome->coreValueContent1(),
            'tCoreValueContent2' => $tHome->coreValueContent2(),
            'tCoreValueContent3' => $tHome->coreValueContent3(),
            'tCoreValueContent4' => $tHome->coreValueContent4(),
            'tCoreValueContent5' => $tHome->coreValueContent5(),
            'tPartner' => $tHome->partner(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "Light Vision | AI solutions";
        $this->metaData->description = "Company specializing in AI solutions and applications";
        $this->metaData->keyWord = "AI solutions";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/home/index.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/home/index.js");
    }

}
