<?php

namespace App\View\Service;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class Xtalab extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tService = LangUtil::service();
        echo $this->templateHelper->getFromTemplateFile('service/xtalab.html',[
            'tXtalabBannerHeaderHTML' => $tService->xtalabBannerHeaderHTML(),
            'tXtalabBannerContentHTML' => $tService->xtalabBannerContentHTML(),
            'tXtalabVideoDemo' => $tService->xtalabVideoDemo(),
            'tXtalabFeatureHeader1' => $tService->xtalabFeatureHeader1(),
            'tXtalabFeatureHeader2HTML' => $tService->xtalabFeatureHeader2HTML(),
            'tXtalabFeatureItemTitle1' => $tService->xtalabFeatureItemTitle1(),
            'tXtalabFeatureItemTitle2' => $tService->xtalabFeatureItemTitle2(),
            'tXtalabFeatureItemTitle3' => $tService->xtalabFeatureItemTitle3(),
            'tXtalabFeatureItemTitle4' => $tService->xtalabFeatureItemTitle4(),
            'tXtalabFeatureItemTitle5' => $tService->xtalabFeatureItemTitle5(),
            'tXtalabFeatureItemContent1HTML' => $tService->xtalabFeatureItemContent1HTML(),
            'tXtalabFeatureItemContent2HTML' => $tService->xtalabFeatureItemContent2HTML(),
            'tXtalabFeatureItemContent3HTML' => $tService->xtalabFeatureItemContent3HTML(),
            'tXtalabFeatureItemContent4HTML' => $tService->xtalabFeatureItemContent4HTML(),
            'tXtalabFeatureItemContent5HTML' => $tService->xtalabFeatureItemContent5HTML(),
            'tXtalabType' => $tService->xtalabType(),
            'tXtalabTypeContent1' => $tService->xtalabTypeContent1(),
            'tXtalabTypeContent2' => $tService->xtalabTypeContent2(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "Xtalab";
        $this->metaData->description = "AI-based microscopic image analysis";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/service/xtalab.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/service/xtalab.js");
    }
    protected function getHeaderMenuActive(): array {
        return ['service'];
    }
}
