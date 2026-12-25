<?php

namespace Seblhaire\Uploader\Contracts;

use Seblhaire\Uploader\Classes\Uploader;

interface UploaderServiceContract {

    public function init(
        string $uploaderElement, 
        string $label, 
        string $url, 
        array $options = array(), 
        array $additionalParams = array()
    ): Uploader;
}
