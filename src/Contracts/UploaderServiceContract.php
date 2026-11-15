<?php

namespace Seblhaire\Uploader\Contracts;

interface UploaderServiceContract {

    public function init($uploaderElement, $label, $url, $options = array(), $additionalParams = array());
}
