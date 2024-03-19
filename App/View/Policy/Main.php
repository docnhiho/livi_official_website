<?php

namespace App\View\Policy;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class Main extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tPrivacyPolicy = LangUtil::privacyPolicy();
        echo $this->templateHelper->getFromTemplateFile('policy/index.html',[
            'tPrivacyPolicy' => $tPrivacyPolicy->privacyPolicy(),
            'tPrivacyPolicyIntro1' => $tPrivacyPolicy->privacyPolicyIntro1(),
            'tPrivacyPolicyIntro2' => $tPrivacyPolicy->privacyPolicyIntro2(),
            'tPrivacyPolicyContent' => $tPrivacyPolicy->privacyPolicyContent(),
            'tPrivacyPolicy1' => $tPrivacyPolicy->privacyPolicy1(),
            'tPrivacyPolicy2' => $tPrivacyPolicy->privacyPolicy2(),
            'tPrivacyPolicy3' => $tPrivacyPolicy->privacyPolicy3(),
            'tPrivacyPolicy4' => $tPrivacyPolicy->privacyPolicy4(),
            'tPrivacyPolicy5' => $tPrivacyPolicy->privacyPolicy5(),
            'tPrivacyPolicy6' => $tPrivacyPolicy->privacyPolicy6(),
            'tPrivacyPolicy7' => $tPrivacyPolicy->privacyPolicy7(),
            'tPrivacyPolicy8' => $tPrivacyPolicy->privacyPolicy8(),
            'tPrivacyPolicy9' => $tPrivacyPolicy->privacyPolicy9(),
            'tPrivacyPolicy10' => $tPrivacyPolicy->privacyPolicy10(),
            'tPrivacyPolicy11' => $tPrivacyPolicy->privacyPolicy11(),
            'tPrivacyPolicy12' => $tPrivacyPolicy->privacyPolicy12(),
            'tPrivacyPolicy1Intro' => $tPrivacyPolicy->privacyPolicy1Intro(),
            'tPrivacyPolicy1Item1' => $tPrivacyPolicy->privacyPolicy1Item1(),
            'tPrivacyPolicy1Item1Content' => $tPrivacyPolicy->privacyPolicy1Item1Content(),
            'tPrivacyPolicy1Item2' => $tPrivacyPolicy->privacyPolicy1Item2(),
            'tPrivacyPolicy1Item2Content' => $tPrivacyPolicy->privacyPolicy1Item2Content(),
            'tPrivacyPolicy1Item3' => $tPrivacyPolicy->privacyPolicy1Item3(),
            'tPrivacyPolicy1Item3Content' => $tPrivacyPolicy->privacyPolicy1Item3Content(),
            'tPrivacyPolicy1Item4' => $tPrivacyPolicy->privacyPolicy1Item4(),
            'tPrivacyPolicy1Item4Content' => $tPrivacyPolicy->privacyPolicy1Item4Content(),
            'tPrivacyPolicy1Item5' => $tPrivacyPolicy->privacyPolicy1Item5(),
            'tPrivacyPolicy1Item5Content' => $tPrivacyPolicy->privacyPolicy1Item5Content(),
            'tPrivacyPolicy2Intro' => $tPrivacyPolicy->privacyPolicy2Intro(),
            'tPrivacyPolicy2Item1' => $tPrivacyPolicy->privacyPolicy2Item1(),
            'tPrivacyPolicy2Item2' => $tPrivacyPolicy->privacyPolicy2Item2(),
            'tPrivacyPolicy2Item3' => $tPrivacyPolicy->privacyPolicy2Item3(),
            'tPrivacyPolicy3Intro' => $tPrivacyPolicy->privacyPolicy3Intro(),
            'tPrivacyPolicy4Item1' => $tPrivacyPolicy->privacyPolicy4Item1(),
            'tPrivacyPolicy4Item1Table11' => $tPrivacyPolicy->privacyPolicy4Item1Table11(),
            'tPrivacyPolicy4Item1Table12' => $tPrivacyPolicy->privacyPolicy4Item1Table12(),
            'tPrivacyPolicy4Item1Table21' => $tPrivacyPolicy->privacyPolicy4Item1Table21(),
            'tPrivacyPolicy4Item1Table22' => $tPrivacyPolicy->privacyPolicy4Item1Table22(),
            'tPrivacyPolicy4Item1Table31' => $tPrivacyPolicy->privacyPolicy4Item1Table31(),
            'tPrivacyPolicy4Item1Table32' => $tPrivacyPolicy->privacyPolicy4Item1Table32(),
            'tPrivacyPolicy4Item1Table41' => $tPrivacyPolicy->privacyPolicy4Item1Table41(),
            'tPrivacyPolicy4Item1Table42' => $tPrivacyPolicy->privacyPolicy4Item1Table42(),
            'tPrivacyPolicy4Item2' => $tPrivacyPolicy->privacyPolicy4Item2(),
            'tPrivacyPolicy5Item1' => $tPrivacyPolicy->privacyPolicy5Item1(),
            'tPrivacyPolicy5Item1Child1' => $tPrivacyPolicy->privacyPolicy5Item1Child1(),
            'tPrivacyPolicy5Item1Child2' => $tPrivacyPolicy->privacyPolicy5Item1Child2(),
            'tPrivacyPolicy5Item1Child3' => $tPrivacyPolicy->privacyPolicy5Item1Child3(),
            'tPrivacyPolicy5Item1Child4' => $tPrivacyPolicy->privacyPolicy5Item1Child4(),
            'tPrivacyPolicy5Item2' => $tPrivacyPolicy->privacyPolicy5Item2(),
            'tPrivacyPolicy5Item3' => $tPrivacyPolicy->privacyPolicy5Item3(),
            'tPrivacyPolicy5Item4' => $tPrivacyPolicy->privacyPolicy5Item4(),
            'tPrivacyPolicy6Item1' => $tPrivacyPolicy->privacyPolicy6Item1(),
            'tPrivacyPolicy6Item1Child1' => $tPrivacyPolicy->privacyPolicy6Item1Child1(),
            'tPrivacyPolicy6Item1Child2' => $tPrivacyPolicy->privacyPolicy6Item1Child2(),
            'tPrivacyPolicy6Item1Child3' => $tPrivacyPolicy->privacyPolicy6Item1Child3(),
            'tPrivacyPolicy6Item1Child4' => $tPrivacyPolicy->privacyPolicy6Item1Child4(),
            'tPrivacyPolicy6Item2' => $tPrivacyPolicy->privacyPolicy6Item2(),
            'tPrivacyPolicy6Item2Child1' => $tPrivacyPolicy->privacyPolicy6Item2Child1(),
            'tPrivacyPolicy6Item2Child1Table11' => $tPrivacyPolicy->privacyPolicy6Item2Child1Table11(),
            'tPrivacyPolicy6Item2Child1Table12' => $tPrivacyPolicy->privacyPolicy6Item2Child1Table12(),
            'tPrivacyPolicy6Item2Child2' => $tPrivacyPolicy->privacyPolicy6Item2Child2(),
            'tPrivacyPolicy6Item2Child2Table11' => $tPrivacyPolicy->privacyPolicy6Item2Child2Table11(),
            'tPrivacyPolicy6Item2Child2Table12' => $tPrivacyPolicy->privacyPolicy6Item2Child2Table12(),
            'tPrivacyPolicy6Item2Child2Table21' => $tPrivacyPolicy->privacyPolicy6Item2Child2Table21(),
            'tPrivacyPolicy6Item2Child2Table22' => $tPrivacyPolicy->privacyPolicy6Item2Child2Table22(),
            'tPrivacyPolicy6Item2Child2Table3' => $tPrivacyPolicy->privacyPolicy6Item2Child2Table3(),
            'tPrivacyPolicy6Item2Child3' => $tPrivacyPolicy->privacyPolicy6Item2Child3(),
            'tPrivacyPolicy6Item2Child3Table11' => $tPrivacyPolicy->privacyPolicy6Item2Child3Table11(),
            'tPrivacyPolicy6Item2Child3Table12' => $tPrivacyPolicy->privacyPolicy6Item2Child3Table12(),
            'tPrivacyPolicy6Item2Child3Table21' => $tPrivacyPolicy->privacyPolicy6Item2Child3Table21(),
            'tPrivacyPolicy6Item2Child3Table22' => $tPrivacyPolicy->privacyPolicy6Item2Child3Table22(),
            'tPrivacyPolicy7Item1' => $tPrivacyPolicy->privacyPolicy7Item1(),
            'tPrivacyPolicy7Item2' => $tPrivacyPolicy->privacyPolicy7Item2(),
            'tPrivacyPolicy7Item3' => $tPrivacyPolicy->privacyPolicy7Item3(),
            'tPrivacyPolicy7Item3Child1' => $tPrivacyPolicy->privacyPolicy7Item3Child1(),
            'tPrivacyPolicy7Item3Child2' => $tPrivacyPolicy->privacyPolicy7Item3Child2(),
            'tPrivacyPolicy7Item3Child3' => $tPrivacyPolicy->privacyPolicy7Item3Child3(),
            'tPrivacyPolicy7Item3Child3Table11' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table11(),
            'tPrivacyPolicy7Item3Child3Table12' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table12(),
            'tPrivacyPolicy7Item3Child3Table13' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table13(),
            'tPrivacyPolicy7Item3Child3Table21' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table21(),
            'tPrivacyPolicy7Item3Child3Table22' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table22(),
            'tPrivacyPolicy7Item3Child3Table32' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table32(),
            'tPrivacyPolicy7Item3Child3Table42' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table42(),
            'tPrivacyPolicy7Item3Child3Table52' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table52(),
            'tPrivacyPolicy7Item3Child3Table61' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table61(),
            'tPrivacyPolicy7Item3Child3Table62' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table62(),
            'tPrivacyPolicy7Item3Child3Table72' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table72(),
            'tPrivacyPolicy7Item3Child3Table81' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table81(),
            'tPrivacyPolicy7Item3Child3Table82' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table82(),
            'tPrivacyPolicy7Item3Child3Table91' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table91(),
            'tPrivacyPolicy7Item3Child3Table92' => $tPrivacyPolicy->privacyPolicy7Item3Child3Table92(),
            'tPrivacyPolicy7Item3Child3TableYears' => $tPrivacyPolicy->privacyPolicy7Item3Child3TableYears(),
            'tPrivacyPolicy7Item3Child3TableMonths' => $tPrivacyPolicy->privacyPolicy7Item3Child3TableMonths(),
            'tPrivacyPolicy8Item1' => $tPrivacyPolicy->privacyPolicy8Item1(),
            'tPrivacyPolicy8Item2' => $tPrivacyPolicy->privacyPolicy8Item2(),
            'tPrivacyPolicy8Item2Child1' => $tPrivacyPolicy->privacyPolicy8Item2Child1(),
            'tPrivacyPolicy8Item2Child2' => $tPrivacyPolicy->privacyPolicy8Item2Child2(),
            'tPrivacyPolicy8Item2Child3' => $tPrivacyPolicy->privacyPolicy8Item2Child3(),
            'tPrivacyPolicy9Item1' => $tPrivacyPolicy->privacyPolicy9Item1(),
            'tPrivacyPolicy9Item1Table11' => $tPrivacyPolicy->privacyPolicy9Item1Table11(),
            'tPrivacyPolicy9Item1Table12' => $tPrivacyPolicy->privacyPolicy9Item1Table12(),
            'tPrivacyPolicy9Item1Table21' => $tPrivacyPolicy->privacyPolicy9Item1Table21(),
            'tPrivacyPolicy9Item1Table22' => $tPrivacyPolicy->privacyPolicy9Item1Table22(),
            'tPrivacyPolicy9Item1Table31' => $tPrivacyPolicy->privacyPolicy9Item1Table31(),
            'tPrivacyPolicy9Item1Table32' => $tPrivacyPolicy->privacyPolicy9Item1Table32(),
            'tPrivacyPolicy9Item2' => $tPrivacyPolicy->privacyPolicy9Item2(),
            'tPrivacyPolicy10Intro' => $tPrivacyPolicy->privacyPolicy10Intro(),
            'tPrivacyPolicy11Intro' => $tPrivacyPolicy->privacyPolicy11Intro(),
            'tPrivacyPolicy11Item1' => $tPrivacyPolicy->privacyPolicy11Item1(),
            'tPrivacyPolicy11Item2' => $tPrivacyPolicy->privacyPolicy11Item2(),
            'tPrivacyPolicy11Item3' => $tPrivacyPolicy->privacyPolicy11Item3(),
            'tPrivacyPolicy11Item4' => $tPrivacyPolicy->privacyPolicy11Item4(),
            'tPrivacyPolicy11Website' => $tPrivacyPolicy->privacyPolicy11Website(),
            'tPrivacyPolicy11Phone' => $tPrivacyPolicy->privacyPolicy11Phone(),
            'tPrivacyPolicy11WithoutCodeArea' => $tPrivacyPolicy->privacyPolicy11WithoutCodeArea(),
            'tPrivacyPolicy12Intro' => $tPrivacyPolicy->privacyPolicy12Intro(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "Light Vision | AI solutions";
        $this->metaData->description = "Company specializing in AI solutions and applications";
        $this->metaData->keyWord = "AI solutions";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/policy/index.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/policy/index.js");
    }

}
