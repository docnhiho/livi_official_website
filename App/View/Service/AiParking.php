<?php

namespace App\View\Service;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class AiParking extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tService = LangUtil::service();
        $tCommon = LangUtil::common();
        echo $this->templateHelper->getFromTemplateFile('service/aiParking.html',[
            'tParkingDefine1' => $tService->parkingDefine1(),
            'tParkingDefine2' => $tService->parkingDefine2(),
            'tParkingDefine3' => $tService->parkingDefine3(),
            'tParkingFeature' => $tService->parkingFeature(),
            'tParkingFeature1front' => $tService->parkingFeature1front(),
            'tParkingFeature2front' => $tService->parkingFeature2front(),
            'tParkingFeature3front' => $tService->parkingFeature3front(),
            'tParkingFeature4front' => $tService->parkingFeature4front(),
            'tParkingFeature1back' => $tService->parkingFeature1back(),
            'tParkingFeature2back' => $tService->parkingFeature2back(),
            'tParkingFeature3back' => $tService->parkingFeature3back(),
            'tParkingFeature4back' => $tService->parkingFeature4back(),
            'tParkingCoreValue' => $tService->parkingCoreValue(),
            'tParkingCoreValue1' => $tService->parkingCoreValue1(),
            'tParkingCoreValue2' => $tService->parkingCoreValue2(),
            'tParkingCoreValue3' => $tService->parkingCoreValue3(),
            'tParkingCoreValue4' => $tService->parkingCoreValue4(),
            'tParkingCoreValue5' => $tService->parkingCoreValue5(),
            'tParkingDemo' => $tService->parkingDemo(),
            'tParkingTryIt' => $tService->tryIt(),
            'tParkingAndroid' => $tService->parkingAndroid(),
            'tParkingIOS' => $tService->parkingIOS(),
            'tParkingKnowMore' => $tService->parkingKnowMore(),
            'tParkingContact' => $tCommon->menuContact(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "AI Parking";
        $this->metaData->description = "AI Parking application, find and share parking lot easy";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/service/aiParking.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/service/aiParking.js");
    }
    protected function getHeaderMenuActive(): array {
        return ['service'];
    }
}
