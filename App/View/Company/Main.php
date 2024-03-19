<?php

namespace App\View\Company;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class Main extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tAboutUs = LangUtil::aboutUs();
        echo $this->templateHelper->getFromTemplateFile('company/index.html',[
            'tAboutUs' => $tAboutUs->aboutUs(),
            'tAboutUsIntroHtml' => $tAboutUs->aboutUsIntroHtml(),
            'tAboutUsCorporatePhilosophy' => $tAboutUs->aboutUsCorporatePhilosophy(),
            'tAboutUsCorporatePhilosophy1Html' => $tAboutUs->aboutUsCorporatePhilosophy1Html(),
            'tAboutUsCorporatePhilosophy2Html' => $tAboutUs->aboutUsCorporatePhilosophy2Html(),
            'tAboutUsCorporatePhilosophy3Html' => $tAboutUs->aboutUsCorporatePhilosophy3Html(),
            'tAboutUsMajorBusiness' => $tAboutUs->aboutUsMajorBusiness(),
            'tAboutUsMajorBusiness1' => $tAboutUs->aboutUsMajorBusiness1(),
            'tAboutUsMajorBusiness2' => $tAboutUs->aboutUsMajorBusiness2(),
            'tAboutUsMajorBusiness3' => $tAboutUs->aboutUsMajorBusiness3(),
            'tAboutUsMajorBusiness4' => $tAboutUs->aboutUsMajorBusiness4(),
            'tAboutUsHistory' => $tAboutUs->aboutUsHistory(),
            'tAboutUsHistoryDate1' => $tAboutUs->aboutUsHistoryDate1(),
            'tAboutUsHistoryDate2' => $tAboutUs->aboutUsHistoryDate2(),
            'tAboutUsHistoryDate3' => $tAboutUs->aboutUsHistoryDate3(),
            'tAboutUsHistoryDate4' => $tAboutUs->aboutUsHistoryDate4(),
            'tAboutUsHistoryDate5' => $tAboutUs->aboutUsHistoryDate5(),
            'tAboutUsHistoryDate6' => $tAboutUs->aboutUsHistoryDate6(),
            'tAboutUsHistoryDate7' => $tAboutUs->aboutUsHistoryDate7(),
            'tAboutUsHistoryDate8' => $tAboutUs->aboutUsHistoryDate8(),
            'tAboutUsHistoryDate10' => $tAboutUs->aboutUsHistoryDate10(),
            'tAboutUsHistoryDate11' => $tAboutUs->aboutUsHistoryDate11(),
            'tAboutUsHistoryContent1' => $tAboutUs->aboutUsHistoryContent1(),
            'tAboutUsHistoryContent2' => $tAboutUs->aboutUsHistoryContent2(),
            'tAboutUsHistoryContent3' => $tAboutUs->aboutUsHistoryContent3(),
            'tAboutUsHistoryContent4' => $tAboutUs->aboutUsHistoryContent4(),
            'tAboutUsHistoryContent5' => $tAboutUs->aboutUsHistoryContent5(),
            'tAboutUsHistoryContent6' => $tAboutUs->aboutUsHistoryContent6(),
            'tAboutUsHistoryContent7' => $tAboutUs->aboutUsHistoryContent7(),
            'tAboutUsHistoryContent8' => $tAboutUs->aboutUsHistoryContent8(),
            'tAboutUsHistoryContent9' => $tAboutUs->aboutUsHistoryContent9(),
            'tAboutUsHistoryContent10' => $tAboutUs->aboutUsHistoryContent10(),
            'tAboutUsHistoryContent11' => $tAboutUs->aboutUsHistoryContent11(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "Light Vision | AI solutions";
        $this->metaData->description = "Company specializing in AI solutions and applications";
        $this->metaData->keyWord = "AI solutions";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/company/index.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/company/index.js");
    }

}
