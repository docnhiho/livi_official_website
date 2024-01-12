<?php

namespace App\Base;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\TimeUtil as TimeUtil;

/**
 * Customize the admin view for this website.
 *
 */
abstract class ViewAdmin extends View {

    public function __construct() {
        parent::__construct();
    }

    /**
     * {@inheritDoc}
     */
    public function render() {
        $this->setDefaultData();
        $this->init();

        $dynamicPageContent = '';

        ob_start();
        $this->renderAdminContent();
        $dynamicPageContent = ob_get_contents();
        ob_clean();
        ob_end_flush();

        // For css
        $cssString = '';
        if (!empty($this->metaData->css)) {
            foreach ($this->metaData->css as $r) {
                $r = Css::cast($r);
                if ($r->renderType == Css::RENDER_FILE) {
                    $cssString .= "<style class='styleload' data-href='" . $r->file . "' data-loaded = 'false'></style>\n";
                } else {
                    $cssString .= '<style data-file="' . $r->file . '">' . file_get_contents($r->file) . "</style>\n";
                }
            }
        }

        // For js
        $jsBodyEnd = '';
        if (!empty($this->metaData->js)) {
            foreach ($this->metaData->js as $r) {
                $r = Js::cast($r);
                if ($r->pos == Js::POS_BODY_END) {
                    if ($r->renderType == Js::RENDER_FILE) {
                        $jsBodyEnd .= "<script src='" . $r->file . "' " . (($r->async) ? 'async' : '') . " " . (($r->defer) ? 'defer' : '') . "></script>\n";
                    } else {
                        $jsBodyEnd .= '<script data-file="' . $r->file . '">' . file_get_contents($r->file) . "</script>\n";
                    }
                }
            }
        }

        echo $this->templateHelper->getFromTemplateFile('admin.html', [
            'title'               => $this->metaData->title,
            'author'              => $this->metaData->author,
            'baseurl'             => $this->metaData->baseurl,
            'avatar'              => $this->userInfo['avatar_verysmall'],
            'realname'              => $this->userInfo['name'],
            'nav'                 => $this->getAdminNav(),
            'content'             => $dynamicPageContent,
            'year'                => (new TimeUtil())->setTime(time())->toString('[nam]'),
            'data.css'         => $cssString,
            'data.js_body_end' => $jsBodyEnd,
        ]);
    }

    abstract protected function init();

    abstract protected function renderAdminContent(): void;

    abstract protected function breadcumps(): array;

    private function getAdminNav(): string {
        $ar_action       = [
            'dashboard' => [
                'label' => "<i class='fa fa-line-chart'></i><span class='margin-left submenu-item-title title-active'> Thống kê</span>",
                'quyen' => 2,
                'link'  => 'admin/dashboard'
            ],
            'setting'   => [
                'label'   => "<i class='fa fa-cogs'></i><span class='margin-left submenu-item-title title-active'> Cài đặt</span>",
                'quyen'   => 2,
                'link'    => 'admin/setting',
                'subMenu' => [
                    'setting_param'   => [
                        'label' => "<span class='submenu-item-child-title title-active'><i class='fa-solid fa-caret-right icon-active'></i> Cấu hình website</span>",
                        'link'  => 'admin/settingParam'
                    ]
                ]
            ],
            'user'      => [
                'label' => "<i class='fa fa-users'></i><span class='margin-left submenu-item-title title-active'> Thành viên</span>",
                'quyen' => 2,
                'link'  => 'admin/user'
            ],
            'data'      => [
                'label'   => "<i class='fa fa-database'></i><span class='margin-left submenu-item-title title-active'> Dữ liệu</span>",
                'quyen'   => 2,
                'link'    => 'admin/data',
                'subMenu' => [
                    'contactForm' => [
                        'label' => "<span class='submenu-item-child-title title-active'><i class='fa-solid fa-caret-right icon-active'></i> Form liên hệ</span>",
                        'link'  => 'admin/contactForm'
                    ]
                ]
            ],
        ];
        $str_menu        = "";
        $subMenuTemplate = $this->templateHelper->loadTemplate("admin/submenu_item.html");
        $breadcumps      = $this->breadcumps();
        foreach ($ar_action as $key => $value) {
            if ($this->userInfo['role'] >= $value['quyen']) {//có quyền thao tác với chức năng hiện tại
                $temp_current = "";
                if (isset($breadcumps[0]) && $breadcumps[0] == $key) {
                    $temp_current = " active ";
                }
                $str_menu .= "<a class='submenu-item" . $temp_current . "' href='" . $value['link'] . "' disable>" . $value['label'] . "</a>";
                if (!empty($value['subMenu'])) {
                    $subMenu  = $value['subMenu'];
                    $str_menu .= "<div class='admin-submenu-box'>";
                    foreach ($subMenu as $subKey => $subMenuItem) {
                        $str_menu .= $this->templateHelper->getFromTemplate($subMenuTemplate, [
                            'link'         => $subMenuItem['link'],
                            'label'        => $subMenuItem['label'],
                            'active_class' => (isset($breadcumps[1]) && $breadcumps[1] == $subKey) ? ' active ' : '',
                        ]);
                    }
                    $str_menu .= "</div>";
                }
            }
        }
        return $str_menu;
    }

    private function setDefaultData() {
        // For metadata
        $this->metaData->author = 'Light Vision';
        $this->metaData->title  = 'Admin';

        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/lib.min.css", Css::RENDER_PLAIN);
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/common.min.css", Css::RENDER_PLAIN);
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/admin/admin_lib.min.css', Css::RENDER_PLAIN);
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/admin/common.min.css', Css::RENDER_FILE);

        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/jquery-3.6.0.min.js");
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/common.js");
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/mustache.js");
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/admin/common.js');
    }

}
