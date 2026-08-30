<?php
namespace app\api\DummyJson;

use app\api\inner\RequestClass;

class RefreshTokens extends BaseRequestClass
{
    public function __construct(string $refreshToken)
    {
        parent::__construct(
            DummyJson::REQ_METHOD_POST,
            [
                'refreshToken' => $refreshToken,
            ]
        );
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