<?php
namespace app\models\inner;


trait ModelTypePart {
    final static function TYPE() {
        return __CLASS__; // <-- Possible because this is trait
    }
}