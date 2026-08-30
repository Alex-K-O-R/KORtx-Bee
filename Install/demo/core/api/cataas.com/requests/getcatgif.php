<?php
namespace app\api\CataasCom;

use app\api\inner\RequestClass;

class GetCatGif extends RequestClass
{
    public function __construct()
    {
        parent::__construct(
            CatApi::REQ_METHOD_GET
        );
    }

    public function getData()
    {
        return [];
    }

    /**
     * @param mixed $result
     * @return string
     */
    public function getResultFromResponse($result)
    {
        return $result;
    }


}