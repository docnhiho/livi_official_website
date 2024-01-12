<?php

namespace App\View\Errors;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;

class Notfound extends \App\Base\ViewPublic {

    protected function renderMain() {
        echo $this->templateHelper->getFromTemplateFile('errors/notfound.html', []);
    }

    protected function init() {
        $this->metaData->title = 'Trang không tồn tại';
        $this->metaData->description = 'Trang bạn vừa yêu cầu không có trên hệ thống, hoặc đã được di chuyển đến nơi khác. Bạn có thể quay lại trang chủ ngay bây giờ';
        
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/errors/notFound.min.css', Css::RENDER_FILE);
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/errors/notFound.js');
    }

}
