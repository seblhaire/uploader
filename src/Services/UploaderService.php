<?php

namespace Seblhaire\Uploader\Services;

use Carbon\Carbon;

use Seblhaire\Uploader\Contracts\UploaderServiceContract;
use Seblhaire\Uploader\Classes\Uploader;

final class UploaderService implements UploaderServiceContract {

    private $uploaderElement = null;
    private $label = null;
    private $url = null;
    private $aOptions = array();

    public function init(
        string $uploaderElement, 
        string $label, 
        string $url, 
        array $options = array(), 
        array $additionalParams = array()
    ): Uploader 
    {
        return new Uploader($uploaderElement, $label, $url, $options, $additionalParams);
    }
}
