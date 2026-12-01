<?php

namespace app\api\inner;

use app\utilities\inner\Arrays;
use app\utilities\inner\Strings;

abstract class API
{
    const DEBUG_MODE = false;

    const REQ_METHOD_POST = "POST";
    const REQ_METHOD_GET = "GET";
    const REQ_METHOD_DOWNLOAD = "DOWNLOAD";
    const REQ_METHOD_HEAD = "HEAD";
    const REQ_METHOD_PUT = "PUT";
    const REQ_METHOD_DELETE = "DELETE";

    const API_RESPONSE_SUCCESSFUL_CODES = [200, 201];

    /**
     * @var string
     */
    protected $key = '';

    /**
     * @var string
     */
    protected $entryPointUrl = '';

    /**
     * @var array
     */
    private $headers = array();

    /**
     * @var HttpClient|null
     */
    private $client = null;

    /**
     * @return string
     */
    public abstract function getToken(): string;

    /**
     * @return string
     */
    public abstract static function getApiEntryPointUrl(): string;

    /**
     * @return string
     */
    public abstract static function getRemoteAPIDomain(): string;

    /**
     * @param string $line
     */
    protected abstract function writeLog(string $line): void;

    /**
     * Non transport level API error
     * @var ?string
     */
    protected $lastApiError = null;

    /**
     * @param string $lastApiError
     */
    public function setLastApiError(string $lastApiError): void
    {
        $this->lastApiError = $lastApiError;
    }


    public function getLastError(): ?string
    {
        return $this->client->getLastError() ?? $this->lastApiError;
    }

    public function getLastResponseStatusCode(): ?int
    {
        return $this->client->getLastStatusCode();
    }

    /**
     * API constructor.
     * @param HttpClient $client
     */
    public function __construct(HttpClient $client)
    {
        $this->key = static::getToken();

        $domain = static::getRemoteAPIDomain();

        $domain = ($domain[mb_strlen($domain)-1] === '/') ? mb_substr($domain, 0, -1) : $domain;
        $this->entryPointUrl = $domain . static::getApiEntryPointUrl();
        $this->client = $client;
    }

    /**
     * Function sets up headers from Key-Value array, deletes headers with null values
     *
     * @param array $headers
     * @return $this
     */
    public function setHeaders(array $headers): API
    {
        $this->headers = $headers;

        foreach ($headers as $header => $val) {
            if (is_null($val)) {
                unset($this->headers[$header]);
            }
        }

        return $this;
    }

    /**
     * @return static
     */
    protected function setupDefaultHeaders(): API
    {
        return $this->setHeaders([
            'Authorization' => 'Bearer '.static::getToken(),
            'Content-Type' => 'application/json',
        ]);
    }


    public function doRequest(string $path, RequestClass $request)
    {
        $result = null;

        try {
            $finalUrl = $this->getFinalUrl($this->entryPointUrl, $path);
            $urlParams = $request->getUrlParams();
            $finalUrl = strtr($finalUrl, $urlParams);

            if (empty($this->headers))
                $this->setupDefaultHeaders();

            $finalHeaders = $request->getSpecialHeaders() + $this->headers;

            $requestBeginTime = microtime(true);

            switch ($request->getMethod()) {
                case self::REQ_METHOD_DELETE:
                case self::REQ_METHOD_GET :
                {
                    $resultRaw = $this->client->get($request, $finalUrl, $finalHeaders);
                    break;
                }
                case self::REQ_METHOD_POST :
                case self::REQ_METHOD_PUT :
                {
                    $resultRaw = $this->client->post($request, $finalUrl, $finalHeaders);
                    break;
                }
                case self::REQ_METHOD_HEAD :{
                    $resultRaw = $this->client->head($finalUrl, $finalHeaders);
                    break;
                }
                case self::REQ_METHOD_DOWNLOAD:
                {
                    /*foreach ($data as $fileRemote => $localFile) {
                        $client->download($finalUrl, $localFile); // TODO: ...
                    }*/
                    throw new \Exception('['.$request->getMethod().'] curl method is not yet implemented.');
                    break;
                }

                default:
                    throw new \Exception('Unknown method of curl had been provided.');
            }

            $deltaTime = sprintf('%0.4f', microtime(true) - $requestBeginTime);

            if (static::DEBUG_MODE) {
            static::writeLog("\r\n\r\n".date('d.m.Y H:i:s') . ", #{$request->getId()} {$request->getMethod()}-request to address {$finalUrl} with headers: \r\n".
                var_export($this->headers, true)."; and content: \r\n".var_export($request->getData(), true)
            );
            }

            if (!empty($this->client->getLastError())){
                throw new \Exception("Error executing request [{$this->client->getLastErrorCode()}]: {$this->client->getLastError()} \r\n]");
            }

            $result = $request->getResultFromResponse($resultRaw);

            if (!in_array($this->client->getLastStatusCode(), static::API_RESPONSE_SUCCESSFUL_CODES)) {
                $errorDesc = (is_string($result) && !empty($result)) ? $result : var_export($resultRaw, true);
                throw new \Exception("[{$this->client->getLastStatusCode()}]: " . $errorDesc);
            }

            if (!is_null($result)) {
                static::writeLog("\r\n\r\n".date('d.m.Y H:i:s') . ", #{$request->getId()} - response in {$deltaTime} sec.; code {$this->client->getLastStatusCode()}; contents: \r\n" .
                    var_export($result, true)
                );
            }

        } catch (\Error | \Exception $err) {
            if (empty($this->lastApiError)) {
                $this->setLastApiError($err->getMessage());
            }

            static::writeLog("\r\n\r\n".date('d.m.Y H:i:s') . ', #'.$request->getId().': '.$err->getMessage().' > '.$err->getFile().'['.$err->getLine().']');
        }

        return $result;
    }

    /**
     * @param string $urlString
     * @return string
     */
    private static function getBaseUrl(string $urlString): string
    {
        $urlStringLC = mb_strtolower($urlString);
        return Strings::startsWith($urlStringLC, 'http') ? $urlString : 'https://'.$urlString;
    }

    /**
     * @param string $url
     * @param string $entryPoint
     * @return string
     */
    private function getFinalUrl(string $url, string $entryPoint): string
    {
        $entryPointLC = mb_strtolower($entryPoint);
        return Strings::startsWith($entryPointLC, 'http') ? $entryPoint : self::getBaseUrl($url).$entryPoint;
    }
}