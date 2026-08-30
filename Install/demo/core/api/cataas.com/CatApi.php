<?php


namespace app\api\CataasCom;


use app\api\inner\API;
use app\Application;

class CatApi extends API
{
    public function getToken(): string
    {
        return '';
    }

    public static function getApiEntryPointUrl(): string
    {
        return '';
    }

    public static function getRemoteAPIDomain(): string
    {
        return 'https://cataas.com/';
    }

    protected function writeLog(string $line): void
    {
        if (!empty($this->getLastError()) || !in_array($this->getLastResponseStatusCode(), static::API_RESPONSE_SUCCESSFUL_CODES)) {
            Application::LogTxt($line, 'cataasApi.log');
        }
    }

    protected function setupDefaultHeaders(): API
    {
        return $this;
    }
}