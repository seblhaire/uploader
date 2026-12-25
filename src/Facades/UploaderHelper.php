<?php

namespace Seblhaire\Uploader\Facades;

use Illuminate\Support\Facades\Facade;

final class UploaderHelper extends Facade {

    /**
     * Builds a facade
     *
     * @return [type] [description]
     */
    protected static function getFacadeAccessor(): string {
        return 'UploaderService';
    }
}
