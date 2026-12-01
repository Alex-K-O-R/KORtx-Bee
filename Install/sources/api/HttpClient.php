<?php

namespace app\api\inner;

use app\utilities\inner\DataConversion;

class HttpClient
{
    /**
     * @var resource|false
     */
    protected $curl;

    protected const DEFAULT_CURL_SETTINGS = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 20,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_CONNECTTIMEOUT => 15,
    ];

    /**
     * @var array
     */
    private static $SAVED_SETTINGS = [];

    /**
     * Флаг добавления маркера ВОМ UTF-8 к запросам JSON
     * @var boolean
     */
    private $addBOM = false;

    /**
     * Путь к файлу хранения cookies
     * @var ?string
     */
    private $cookieFile = null;

    /**
     * @var string|null
     */
    private $lastError = null;

    /**
     * @var int|null
     */
    private $lastErrorCode = null;

    /**
     * @var int|null
     */
    private $lastStatusCode = null;

    /**
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError ?: null;
    }

    /**
     * @return int|null
     */
    public function getLastErrorCode(): ?int
    {
        return $this->lastErrorCode ?: null;
    }

    /**
     * @return int|null
     */
    public function getLastStatusCode(): ?int
    {
        return $this->lastStatusCode ?: null;
    }

    /**
     * Constructor - initializes a new cURL handle and sets default options
     */
    public function __construct()
    {
        $this->curl = curl_init();

        $this->setDefaults();

        static::$SAVED_SETTINGS[CURLOPT_HEADER] = static::DEFAULT_CURL_SETTINGS[CURLOPT_HEADER];
        static::$SAVED_SETTINGS[CURLOPT_RETURNTRANSFER] = static::DEFAULT_CURL_SETTINGS[CURLOPT_RETURNTRANSFER];
    }

    /**
     * @return $this
     */
    public function setIncludeHeadersToResponse(): self
    {
        curl_setopt($this->curl, CURLOPT_HEADER, true);
        static::$SAVED_SETTINGS[CURLOPT_HEADER] = true;
        return $this;
    }


    /**
     * @param string|null $pathToPem
     * @return $this
     */
    public function setVerifySSLCertificate(?string $pathToPem = null): self
    {
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYHOST, 2);

        if ($pathToPem) {
            curl_setopt($this->curl, CURLOPT_CAINFO, $pathToPem);
        }

        return $this;
    }


    public function setInsecureSSLMode(): self
    {
        if (defined('CURLOPT_PROXY_SSL_VERIFYPEER') &&  defined('CURLOPT_PROXY_SSL_VERIFYHOST')) {
            curl_setopt($this->curl, CURLOPT_PROXY_SSL_VERIFYPEER, false);
            curl_setopt($this->curl, CURLOPT_PROXY_SSL_VERIFYHOST, 0);
        }
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYHOST, 0);
        return $this;
    }


//PHP_AUTH_USER, PHP_AUTH_PW


    /**
     * @param int $httpVersion
     * @return $this
     */
    public function setForceHttpVersion(int $httpVersion = CURL_HTTP_VERSION_1_0): self
    {
        curl_setopt($this->curl, CURLOPT_HTTP_VERSION, $httpVersion);
        return $this;
    }

    /**
     * @param int $timeout
     * @return $this
     */
    public function setResponseTimeout(int $timeout): self
    {
        curl_setopt($this->curl, CURLOPT_TIMEOUT, $timeout);
        return $this;
    }

    /**
     * @param int $timeout
     * @return $this
     */
    public function setConnectionTimeout(int $timeout): self
    {
        curl_setopt($this->curl, CURLOPT_CONNECTTIMEOUT, $timeout);
        return $this;
    }

    /**
     * @param string $userAgent
     * @return $this
     */
    public function setUserAgentInfo(string $userAgent = 'HTTP-client/3.x.x'): self
    {
        curl_setopt($this->curl, CURLOPT_USERAGENT, $userAgent);
        return $this;
    }

//    /** TODO: ..., split btw API & HttpClient */
//     * @param string $method
//     * @param string $targetUrlToFetchCookies
//     * @param array $requestHeaders
//     * @return $this
//     */
//    public function setLoadAndUseCookiesFrom(string $method, string $targetUrlToFetchCookies, array $requestHeaders): self
//    {
//        $prefix = DBSettings::dbprfx . '_curl_cookies';
//
//        $oldCookies = glob(sys_get_temp_dir() . '/' . $prefix . '*.*');
//
//        foreach ($oldCookies as &$filename) {
//            unlink($filename);
//        }
//
//        $this->cookieFile = tempnam(sys_get_temp_dir(), $prefix);
//
//        curl_setopt ($this->curl, CURLOPT_COOKIEJAR, $this->cookieFile);
//        curl_setopt ($this->curl, CURLOPT_RETURNTRANSFER, static::$SAVED_SETTINGS[CURLOPT_RETURNTRANSFER]);
//        curl_setopt($this->curl, CURLOPT_URL, $targetUrlToFetchCookies);
//        curl_exec($this->curl);
//
//        curl_setopt($this->curl, CURLOPT_COOKIEFILE, $this->cookieFile);
//
//        return $this;
//    }

    /**
     * @param RequestClass $request
     * @param string $url
     * @param array $requestHeaders
     * @return bool|string
     * @throws \Exception
     */
    public function get(RequestClass $request, string $url, array $requestHeaders)
    {
        $data = is_string($request->getData()) ? $request->getData() : http_build_query($request->getData(), '', '&', PHP_QUERY_RFC3986);

        if ($request->getMethod() == API::REQ_METHOD_DELETE) {
            curl_setopt($this->curl, CURLOPT_CUSTOMREQUEST, $request->getMethod());
        }

        curl_setopt(
            $this->curl,
            CURLOPT_URL,
            $url . (empty($request->getData()) ? '' : (($data[0] == '?' ? '' : '?') . $data))
        );

        $response = $this->executeRequest($requestHeaders);

        $this->checkResponseErrorStatus($response);

        return $response;
    }

    /**
     * @param RequestClass $request
     * @param string $url
     * @param array $requestHeaders
     * @return bool|string
     * @throws \Exception
     */
    public function post(RequestClass $request, string $url, array $requestHeaders)
    {
        if ($request->getMethod() == API::REQ_METHOD_POST) {
        curl_setopt($this->curl, CURLOPT_POST, 1);
        } else {
            curl_setopt($this->curl, CURLOPT_CUSTOMREQUEST, $request->getMethod());
        }
        curl_setopt($this->curl, CURLOPT_URL, $url);

        $this->buildPostQueryData($request);

        $response = $this->executeRequest($requestHeaders);

        $this->checkResponseErrorStatus($response);

        return $response;
    }

    /**
     * @param string $url
     * @param array $requestHeaders
     * @return string[]
     */
    public function head(string $url, array $requestHeaders): array
    {
        $result = [];

        curl_setopt($this->curl, CURLOPT_URL, $url);
        curl_setopt($this->curl, CURLOPT_HEADER, true);
        curl_setopt($this->curl, CURLOPT_NOBODY, true);
        curl_setopt($this->curl, CURLOPT_RETURNTRANSFER, false);

        curl_setopt($this->curl, CURLOPT_HEADERFUNCTION, function ($ch, $header) use (&$result) {
            $trimmedHeader = trim($header);
            if (!empty($trimmedHeader)) {
                $result[] = $trimmedHeader;
            }
            return strlen($header);
        });

        $response = $this->executeRequest($requestHeaders);

        $this->checkResponseErrorStatus($response);

        curl_setopt($this->curl, CURLOPT_HEADER, static::$SAVED_SETTINGS[CURLOPT_HEADER]);
        curl_setopt($this->curl, CURLOPT_RETURNTRANSFER, static::$SAVED_SETTINGS[CURLOPT_RETURNTRANSFER]);
        curl_setopt($this->curl, CURLOPT_NOBODY, false);

        return $result;
    }

    /**
     * setDefaults - sets some default cURL options for the request
     *
     * @return void
     */
    private function setDefaults()
    {
        curl_setopt_array($this->curl, static::DEFAULT_CURL_SETTINGS);
    }

    /**
     * Destructor - closes the cURL handle when the object is destroyed
     */
    public function __destruct()
    {
        curl_close($this->curl);
    }

    /**
     * @param RequestClass $request
     */
    protected function buildPostQueryData(RequestClass $request): void
    {
        if (DataConversion::CHECK_IF_JSON($request->getData())) {
            curl_setopt(
                $this->curl,
                CURLOPT_POSTFIELDS,
                ($this->addBOM ? chr(239) . chr(187) . chr(191) : '') . $request->getData()
            );
        } else {
            curl_setopt($this->curl, CURLOPT_POSTFIELDS, http_build_query($request->getData()));
        }
    }

    /**
     * @param array $requestHeaders
     * @return bool|string
     */
    private function executeRequest(array $requestHeaders)
    {
        if (!empty($requestHeaders)) {
            foreach ($requestHeaders as $k => &$v) { $v = is_int($k) ? $v : $k.': '.$v; }

            curl_setopt($this->curl, CURLOPT_HTTPHEADER, array_values($requestHeaders));
        }

        $response = curl_exec($this->curl);

        return $response;
    }

    /**
     * @param $response
     */
    private function checkResponseErrorStatus($response): void
    {
        $this->lastStatusCode = curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE);

        if ($response === false) {
            $this->lastError = curl_error($this->curl);
            $this->lastErrorCode = curl_errno($this->curl);
        }
    }
}