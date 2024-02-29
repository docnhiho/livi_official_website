<?php

namespace App\View\Service;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class ELP extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tService = LangUtil::service();
        echo $this->templateHelper->getFromTemplateFile('service/elp.html',[
            'tElpBannerText1' => $tService->elpBannerText1(),
            'tElpBannerText2' => $tService->elpBannerText2(),
            'tElpBannerRun1' => $tService->elpBannerRun1(),
            'tElpBannerRun2' => $tService->elpBannerRun2(),
            'tElpBannerRun3' => $tService->elpBannerRun3(),
            'tElpFeature1' => $tService->elpFeature1(),
            'tElpFeature2' => $tService->elpFeature2(),
            'tElpFeature3' => $tService->elpFeature3(),
            'tElpFeature4' => $tService->elpFeature4(),
            'tElpAdvantageHeader1' => $tService->elpAdvantageHeader1(),
            'tElpAdvantageHeader2' => $tService->elpAdvantageHeader2(),
            'tElpAdvantageHeader3' => $tService->elpAdvantageHeader3(),
            'tElpAdvantageHeader4' => $tService->elpAdvantageHeader4(),
            'tElpAdvantageContent1' => $tService->elpAdvantageContent1(),
            'tElpAdvantageContent2' => $tService->elpAdvantageContent2(),
            'tElpAdvantageContent3' => $tService->elpAdvantageContent3(),
            'tElpAdvantageContent4' => $tService->elpAdvantageContent4(),
            'tTryIt' => $tService->tryIt(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "ELP-Easy Learning Platform for everyone";
        $this->metaData->description = "Visually impaired-friendly video conference platform";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/service/elp.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/service/elp.js");
    }
    protected function getHeaderMenuActive(): array {
        return ['service'];
    }
}
