<?php
namespace App\View\Contact;
use App\Base\View\Css as Css;
use App\Base\View\MetaData as MetaData;
use App\Helper\LangUtil;

class Index extends \App\Base\ViewPublic{

    protected function init() {
        $this->metaData->title = 'Contact';
        $this->metaData->description = 'Contact us';

        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/contact/index.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/contact/index.js');
    }

    protected function renderMain() {
        $tContact = LangUtil::contact();
        echo $this->templateHelper->getFromTemplateFile('contact/main.html', [
            'tGreeting1' => $tContact->greeting1(),
            'tGreeting2' => $tContact->greeting2(),
            'tNameBranch1' => $tContact->nameBranch1(),
            'tAddressBranch1' => $tContact->addressBranch1(),
            'tBusinessNumberBranch1' => $tContact->businessNumberBranch1(),
            'tRepresentativeBranch1' => $tContact->representativeBranch1(),
            'tPhoneNumberBranch1' => $tContact->phoneNumberBranch1(),
            'tNameBranch2' => $tContact->nameBranch2(),
            'tAddressBranch2' => $tContact->addressBranch2(),
            'tBusinessNumberBranch2' => $tContact->businessNumberBranch2(),
            'tRepresentativeBranch2' => $tContact->representativeBranch2(),
            'tPhoneNumberBranch2' => $tContact->phoneNumberBranch2(),
        ]);
    }

    protected function getHeaderMenuActive(): array {
        return ['contact'];
    }
}