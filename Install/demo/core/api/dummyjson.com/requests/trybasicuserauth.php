<?php
namespace app\api\DummyJson;

use app\api\inner\RequestClass;

class TryBasicUserAuth extends BaseRequestClass
{
    public function __construct(string $login, string $passsword)
    {
        parent::__construct(
            DummyJson::REQ_METHOD_POST,
            [
                'username' => $login,
                'password' => $passsword,
            ]
        );
    }

    public function getData()
    {
        return json_encode(parent::getData());
    }

    /**
     * @param mixed $result
     * @return []|null
     */
    public function getResultFromResponse($result)
    {
        if (!empty($result)) {
            return $this->tryDecodeJson($result);
        }

        return null;
    }
}