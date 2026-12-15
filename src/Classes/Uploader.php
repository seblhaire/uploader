<?php

namespace Seblhaire\Uploader\Classes;

use Carbon\Carbon;

/**
 * Uploader class to manage uploader
 */
final class Uploader {

    private $uploaderElement = null;
    private $label = null;
    private $url = null;
    private $aOptions = array();
    private $additionalParams = array();

    public function __construct($uploaderElement, $label, $url, $options = array(), $additionalParams = array()) {
        $this->uploaderElement = $uploaderElement;
        $this->label = $label;
        $this->url = $url;
        $this->aOptions = array_merge(array_replace(config('uploader'), $options), [
            'csrf' => csrf_token()
        ]);
        ;
        $this->additionalParams = $additionalParams;
    }

    public function getUploader() {
        return "$('#" . $this->uploaderElement . "').data('uploader')";
    }

    public function reset() {
        return $this->getUploader() . ".reset();";
    }

    public function setPath($path, $is_string = true) {
        if ($is_string) {
            return $this->getUploader() . ".setpath('" . $path . "');";
        } else {
            return $this->getUploader() . ".setpath(" . $path . ");";
        }
    }

    public function setstoragename($storagename) {
        return $this->getUploader() . ".setstoragename('" . $storagename . "');";
    }

    public function setmaxsize($size) {
        return $this->getUploader() . ".setmaxsize(" . $size . ");";
    }

    public function setmimes($mimes) {
        return $this->getUploader() . ".setmimes('" . $mimes . "');";
    }

    public function setrename($val) {
        if (is_string($val)) {
            $val = $val == 'true' ? true : false;
        }
        return $this->getUploader() . ".setrename(" . (int) $val . ");";
    }

    public function setfilepattern($pattern) {
        return $this->getUploader() . ".setfilepattern('" . $pattern . "');";
    }

    public function showall() {
        return $this->getUploader() . ".showall();";
    }

    public function showuploader() {
        return $this->getUploader() . ".showuploader();";
    }

    public function hideall() {
        return $this->getUploader() . ".hideall();";
    }

    public function hideuploader() {
        return $this->getUploader() . ".hideuploader();";
    }

    public function toggleall() {
        return $this->getUploader() . ".toggleall();";
    }

    public function toggleuploader() {
        return $this->getUploader() . ".toggleuploader();";
    }

    public function getresultprocessor() {
        return $this->getUploader() . ".getresultprocessor();";
    }

    public function printDiv() {
        $sStr = '<div id="' . $this->uploaderElement . '" class="' . $this->aOptions['maindiv'] . '">' . PHP_EOL;
        $sStr .= '<label id="' . $this->uploaderElement . '-label" class="' . $this->aOptions['labelclass'] . '">' . $this->label . '</label>' . PHP_EOL;
        $sStr .= '<div id="' . $this->uploaderElement . '-zone" class="' . $this->aOptions['uploadzoneclass'] . '"';
        $sStr .= '>';
        $sStr .= '</div>' . PHP_EOL;
        $sStr .= '</div>' . PHP_EOL;    
        return $sStr;
    }


    public function printJsInit(): string {
        $sStr = "$('#" . $this->uploaderElement . "').uploader('" . $this->url;
        $sStr .= "',{acceptable_mimes : '" . $this->aOptions['acceptable_mimes'] . "',";
        $sStr .= " hidden : " . ($this->aOptions['hidden'] ? 'true' : 'false') . ",";
        $sStr .= " hiddenuploader : " . ($this->aOptions['hiddenuploader'] ? 'true' : 'false') . ",";
        $sStr .= " csrf : '" . $this->aOptions['csrf'] . "',";
        $sStr .= " delurl: " . (is_null($this->aOptions['delurl']) ? 'null' : "'" . $this->aOptions['delurl'] . "'") . ",";
        $sStr .= " resultbaseurl: " . (is_null($this->aOptions['resultbaseurl']) ? 'null' : "'" . $this->aOptions['resultbaseurl'] . "'") . ",";
        $sStr .= " multiple : " . ($this->aOptions['multiple'] ? 'true' : 'false') . ",";
        $sStr .= " buttonclass : '" . $this->aOptions['buttonclass'] . "',";
        $sStr .= " draggable : " . ($this->aOptions['draggable'] ? 'true' : 'false') . ",";
        $sStr .= " uploadicon : '" . $this->aOptions['uploadicon'] . "',";
        $sStr .= " droptext : '" . $this->translateOrPrint($this->aOptions['droptext']) . "',";
        $sStr .= " droptextclass : '" . $this->translateOrPrint($this->aOptions['droptextclass']) . "',";
        $sStr .= " uploadtext : '" . $this->translateOrPrint($this->aOptions['uploadtext']) . "',";
        $sStr .= " progbarmainclass : '" . $this->aOptions['progbarmainclass'] . "',";
        $sStr .= " progressbar : '" . $this->aOptions['progressbar'] . "',";
        $sStr .= " resultdivclass : '" . $this->aOptions['resultdivclass'] . "',";
        $sStr .= " additionalparamsfn : " . (is_null($this->aOptions['additionalparamsfn']) ? 'null' : $this->aOptions['additionalparamsfn']) . ",";
        $sStr .= " afteruploadfn : " . (is_null($this->aOptions['afteruploadfn']) ? 'null' : $this->aOptions['afteruploadfn']) . ",";
        $sStr .= " validfeedback : '" . $this->translateOrPrint($this->aOptions['valid-feedback']) . "',";
        $sStr .= " invalidfeedback : '" . $this->translateOrPrint($this->aOptions['invalid-feedback']) . "',";
        $sStr .= " alerterrorclass : '" . $this->aOptions['alerterrorclass'] . "',";
        $sStr .= " alertsuccessclass : '" . $this->aOptions['alertsuccessclass'] . "',";
        $sStr .= " alerttimeout : " . $this->aOptions['alerttimeout'] . ",";
        $sStr .= " path : '" . $this->aOptions['path'] . "',";
        $sStr .= " filepattern: '" . $this->aOptions['filepattern'] . "',";
        $sStr .= " storagename: '" . $this->aOptions['storagename'] . "',";
        $sStr .= " rename: " . ($this->aOptions['rename'] ? 'true' : 'false') . ",";
        $sStr .= " maxfilesizek: " . (is_null($this->aOptions['maxfilesizek']) ? 'null' : $this->aOptions['maxfilesizek']) . ",";
        $sStr .= " failmessage : '" . $this->translateOrPrint($this->aOptions['failmessage']) . "',";
        $sStr .= " delmessage : '" . $this->translateOrPrint($this->aOptions['delete']) . "',";
        $sStr .= " resultprocessor : " . $this->aOptions['resultprocessor'] . ","; // . "'";
        $sStr .= " filecontainerclass : '" . $this->aOptions['filecontainerclass'] . "',";
        $sStr .= " filecontainer : " . $this->aOptions['filecontainer'];
        if (isset($this->aOptions['errorfn'])) {
            $sStr .= ", errorfn : " . $this->aOptions['errorfn'];
        }
        $sStr .= " },{ ";
        $params = '';
        foreach ($this->additionalParams as $key => $value) {
            $params .= (strlen($params) > 0 ? "," : '') . $key . " : ";
            if (is_numeric($value)) {
                $params .= $value;
            } else {
                $params .= "'" . addslashes($value) . "'";
            }
        }
        $sStr .= $params . "});";
        return $sStr;
    }

    /**
     * returns a string or passes translation key to translation function
     *
     * @param string $key
     *            normal string or translation key surrounded by #
     * @return string text to display
     */
    private function translateOrPrint($key) {
        if (preg_match('/^\#(.+)\#$/', $key, $matches)) {
            return addslashes(__($matches[1]));
        }
        return $key;
    }

}
