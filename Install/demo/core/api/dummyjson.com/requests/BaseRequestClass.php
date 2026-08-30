<?php


namespace app\api\DummyJson;


use app\api\inner\RequestClass;

abstract class BaseRequestClass extends RequestClass
{
    public function getData()
    {
        return $this->getDataRaw();
    }

    public abstract function getResultFromResponse($result);

    /**
     * @param $result
     * @return mixed
     * @throws \Exception
     */
    protected function tryDecodeJson($result)
    {
        $resultDecoded = json_decode($result, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception(
                'Error parsing json (' . json_last_error() . ') ' . json_last_error_msg() . ' for response: ' . var_export($result, true)
            );
        } else {
            return $resultDecoded;
        }
    }
}