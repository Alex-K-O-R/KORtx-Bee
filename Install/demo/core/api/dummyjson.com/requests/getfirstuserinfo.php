<?php
namespace app\api\DummyJson;

use app\api\inner\RequestClass;

class GetFirstUserInfo extends BaseRequestClass
{
    public function __construct(int $amount = 1, int $skip = 0, array $fieldsToSelect = ['id', 'username', 'password', 'email'])
    {
        parent::__construct(
            DummyJson::REQ_METHOD_GET,
            [
                'limit' => $amount,
                'skip' => $skip,
                'select' => $fieldsToSelect
            ]
        );
    }

    /**
     * @param mixed $result
     * @return []
     */
    public function getResultFromResponse($result)
    {
        if (!empty($result)) {
            $result = $this->tryDecodeJson($result);
            return $result['users'] ? $result['users'][0] : null;
        }

        return null;
    }
}