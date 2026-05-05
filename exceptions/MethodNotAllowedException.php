<?php

namespace exceptions;

class MethodNotAllowedException extends \Exception {

    public function __construct() {
        parent::__construct('Method Not Allowed', 405);
    }
}