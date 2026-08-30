<?php


namespace app\api\DummyJson;


use app\api\inner\API;
use app\Application;

class DummyJson extends API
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
        return 'https://dummyjson.com';
    }

    protected function writeLog(string $line): void
    {
        if (!empty($this->getLastError()) || !in_array($this->getLastResponseStatusCode(), static::API_RESPONSE_SUCCESSFUL_CODES)) {
            Application::LogTxt($line, 'dummyjsonApi.log');
        }
    }

    protected function setupDefaultHeaders(): API
    {
        $this->setHeaders(['Content-Type' => 'application/json']);
        return $this;
    }
}