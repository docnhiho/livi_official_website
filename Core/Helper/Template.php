<?php

namespace Core\Helper;

abstract class Template{

    private $templateFolder = '';

    public function __construct() {
        $this->templateFolder = $this->getTemplateFolder();
    }

    /**
     * Trả về text sau khi thay thế dữ liệu từ một text mẫu.
     * 
     * @param string $template Dữ liệu mẫu. <br> Tất cả các key giữ chỗ sẽ được escape html thành chuỗi html entity, nếu muốn giữ nguyên giá trị, truyền vào key dạng key|html
     * @param array $array_replace Dữ liệu thay thế. key => value.
     * @return string|null -String: khi quá trình thay thế thành công<br>-null: Dữ liệu thay thế được truyền vào không phải là một mảng.
     */
    public function getFromTemplate($template, array $array_replace = []): string {
        //$template = $this->parseForeachs($template);
        $trans = [];
        foreach ($array_replace as $key => $value){
            $keyPreg = preg_quote($key);
            $search = [];
            preg_match_all('/{{' . $keyPreg. '(\|html)*}}/', $template, $search);
            if (!empty($search) && !empty($search[0])){
                foreach ($search[0] as $keyInTemplate){
                    $trans[$keyInTemplate] = $value;
                }
            }
        }

        foreach ($trans as $key => $value){
            if (!strpos($key, '|html')){
                $trans[$key] = StringUtil::toHtml((string)$value);
            }
        }

        return strtr($template, $trans);
    }

    /**
     * Trả về text sau khi đọc file template và thay thế dữ liệu.
     * 
     * @param string $file Path của file template, tính từ thư mục "app/View/template/". <p>Nếu file template không tồn tại, chuỗi nguồn rỗng sẽ được sử dụng làm template.</p>
     * @param array $array_replace Dữ liệu thay thế
     * @return string
     */
    public function getFromTemplateFile($file, $array_replace = []) {
        return $this->getFromTemplate($this->loadTemplate($file), $array_replace);
    }

    /**
     * Trả về text sau khi đọc từ một file template được chỉ định.
     * 
     * @param string $file Path của file template, tính từ thư mục "app/View/template/". <p>Nếu file template không tồn tại, chuỗi nguồn rỗng sẽ được trả về.</p>
     * @return string
     */
    public function loadTemplate($file = '') {
        if (!file_exists($this->templateFolder . $file)) {
            return '';
        }
        return file_get_contents($this->templateFolder . $file);
    }

    protected abstract function getTemplateFolder(): string;
    
    private function parseForeachs(string $input): string {
        $foreachs = [];
        preg_match_all("/\{\{foreach.+\/foreach\}\}/", $input, $foreachs);
        var_dump($foreachs);
        return $input;
    }
}
