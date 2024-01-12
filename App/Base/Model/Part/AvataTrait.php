<?php

namespace App\Base\Model\Part;
use App\Base\Model\Schema\SchemaFactory;
use App\Base\Model\Field\BaseField;

trait AvataTrait {
    public \App\Base\Model\Field\NumberField $fieldAvatarHide;
    public \App\Base\Model\Field\StringField $fieldFileType;
    protected function initAvataTrait() {
        $this->fieldAvatarHide = SchemaFactory::number('m_avata_hide', 'Ẩn hình đại diện')
            ->setEnum([
                AvataIF::VALUE_AVATA_HIDE__NORMAL => "Hiển thị",
                AvataIF::VALUE_AVATA_HIDE__HIDE => "Ẩn",
            ])
            ->setDefault(AvataIF::VALUE_AVATA_HIDE__NORMAL)
            ->createField();

        $this->fieldFileType = SchemaFactory::string('m_file_type', 'File ext')
            ->setMaxLength(20)
            ->createField();
    }

    public function getAvataThumb(string $thumbLabel = 'small'): string {
        if (!isset($this->getAvataThumbConfig()[$thumbLabel])) {
            return $this->getAvataOriginal();
        }
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false){
            $primaryField = BaseField::cast($primaryField);
            $file = $this->getAvataThumbConfig()[$thumbLabel]['path'] . "" . $primaryField->getValue() . ".jpg";
            if (file_exists($file)) {
                return $file;
            }
        }

        return $this->getAvataOriginal();
    }

    public function getAvataOriginal(): string {
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false){
            $primaryField = BaseField::cast($primaryField);
            $id = $primaryField->getValue();
            $baseModel = \App\Base\Model::cast($this);
            $records = $baseModel
                ->db
                ->reset()
                ->where([
                    $primaryField->schema()->name => $id
                ])
                ->get();
            if ($records != false) {
                $record = $records[0];
                $avatar = $this->getAvataFolder() . "" . $id . "." . $record[$this->fieldFileType->schema()->name];
                if (file_exists($avatar)) {
                    return $avatar;
                }
            }
        }

        return $this->getAvataDefault();
    }
    
    public function getAvatarAll(): array{
        $avatars = [
            'original' => $this->getAvataOriginal(),
        ];
        foreach ($this->getAvataThumbConfig() as $key => $config) {
            $avatars[$key] = $this->getAvataThumb($key);
        }
        return $avatars;
    }

    public function getAvataOriginalVirtual(string $virtualSlug = ''): string {
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false) {
            $primaryField = BaseField::cast($primaryField);
            $id = $primaryField->getValue();
            if ($virtualSlug === '') {
                return $this->getAvataOriginal();
            }

            $baseModel = \App\Base\Model::cast($this);
            $records = $baseModel
                 ->db
                ->reset()
                ->where([
                    $primaryField->schema()->name => $id
                ])
                ->get();
            if ($records != false) {
                $record = $records[0];
                $ext = $record[$this->fieldFileType->getValue()];
                $avata = $this->getAvataFolder() . "" . $id . "." . $ext;
                if (file_exists($avata)) {

                    $virtualUrl = \App\Helper\StringUtil::urlEncode($virtualSlug);
                    return $this->getAvataFolderVirtual() . $virtualUrl . "-" . $id . "." . $ext;
                }
            }
        }


        return $this->getAvataDefault();
    }

    public function setAvataThumb(string $avataOriginal = ''): bool {
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false) {
            $primaryField = BaseField::cast($primaryField);
            $id = $primaryField->getValue();
            if (!file_exists($avataOriginal)) {
                $avataOriginal = $this->getAvataOriginal();
            }
            $imageHelper = new \App\Helper\ImageUtil();
            foreach ($this->getAvataThumbConfig() as $key => $avataThumbConfig) {
                $thumb = $imageHelper->resize(
                    $avataOriginal,
                    $avataThumbConfig['path'] . "" . $id, [
                        'width' => $avataThumbConfig['width'],
                        'height' => $avataThumbConfig['height'],
                        'crop' => 'cut',
                        'type' => 'jpg',
                        'quality' => $this->getAvataThumbQuality()
                    ]
                );
            }
            return true;
        }
        return false;
    }

    public function setAvataOriginal(string $avata = ''): bool {
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false) {
            $primaryField = BaseField::cast($primaryField);
            $id = $primaryField->getValue();
            $avata = explode(";base64,", $avata);
            if (count($avata) > 1) {
                $avataMetaData = $avata[0];
                $avata = $avata[1];
                $avata = base64_decode($avata);
                $fileType = false;
                foreach (\App\Config\Common::getImageFileTypes() as $key => $value) {
                    if ("data:" . $value == $avataMetaData) {
                        $fileType = $key;
                    }
                }
                if ($fileType == false) {
                    $fileType = 'gif';
                }
                $filepath = $this->getAvataFolder() . "" . $id . "." . $fileType;
                $this->deleteAvata();
                file_put_contents($filepath, $avata);

                $baseModel = \App\Base\Model::cast($this);
                $baseModel
                    ->db
                    ->reset()
                    ->where([
                        $primaryField->schema()->name => $id
                    ])
                    ->update([
                        $this->fieldFileType->schema()->name => $fileType
                    ]);

                if (file_exists($filepath)) {
                    $this->setAvataThumb($filepath);
                    return true;
                } else {
                    return false;
                }
            }
        }

        return false;
    }

    public function deleteAvata(): bool {
        $primaryField = $this->getPrimaryField();
        if ($primaryField != false) {
            $primaryField = BaseField::cast($primaryField);
            $id = $primaryField->getValue();
            $fileType = '';
            $baseModel = \App\Base\Model::cast($this);
            $records = $baseModel
                ->db
                ->reset()
                ->where([
                    $primaryField->schema()->name => $id
                ])
                ->get();
            if ($records != false) {
                $record = $records[0];
                $fileType = $record[$this->fieldFileType->schema()->name];
            }
            $avataOriginal = $this->getAvataFolder() . "" . $id . "." . $fileType;
            if (file_exists($avataOriginal)) {
                unlink($avataOriginal);
            }
            foreach ($this->getAvataThumbConfig() as $key => $avatarThumbConfig) {
                $thumb = $avatarThumbConfig['path'] . "" . $id . ".jpg";
                if (file_exists($thumb)) {
                    unlink($thumb);
                }
            }
        }

        return true;
    }

    /**
     * Thumbnail avatar
     * Array(
     *      'small'=>Array('path'=>"upload/post_thumb1/", 'width'=>200, 'height'=>200),
     *      'verysmall'=>Array('path'=>"upload/post_thumb2/", 'width'=>100, 'height'=>100)
     * )
     */
    protected abstract function getAvataThumbConfig(): array;

    /**
     * Get default avata
     * This will used in case of not set image
     */
    protected abstract function getAvataDefault(): string;

    /**
     * Get folder that contain image of record
     */
    protected abstract function getAvataFolder(): string;

    /**
     * Get folder that mapping to folder contain image of record
     */
    protected abstract function getAvataFolderVirtual(): string;

    /**
     * Get folder that mapping to folder contain image of record
     */
    protected abstract function getAvataThumbQuality(): int;
}
