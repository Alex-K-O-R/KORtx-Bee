<?php
namespace app\api\inner;

abstract class RequestClass
{
    /**
     * @var string
     */
    protected $method;

    /**
     * @var mixed
     */
    protected $data = [];

    /**
     * @var array
     */
    protected $specialHeaders = [];

    /**
     * @var array
     */
    protected $urlParams = [];

    /**
     * @var string
     */
    protected $id;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * RequestClass constructor.
     * @param string $method
     * @param mixed $data
     * @param array $specialHeaders
     * @param array $urlParams
     */
    public function __construct(string $method, mixed $data = null, array $specialHeaders = [], array $urlParams = [])
    {
        $this->method = mb_strtoupper($method);
        $this->data = $data;
        $this->urlParams = $urlParams;
        $this->specialHeaders = $specialHeaders;
        $this->id = uniqid();
    }

    /**
     * @return array
     */
    public function getDataRaw(): mixed
    {
        return $this->data;
    }

    /**
     * @return mixed
     */
    public abstract function getData();

    /**
     * @param mixed $result
     * @return mixed
     */
    public abstract function getResultFromResponse($result);

    /**
     * @return array
     */
    public function getUrlParams(): array
    {
        return $this->urlParams;
    }

    /**
     * @return array
     */
    public function getSpecialHeaders(): array
    {
        return $this->specialHeaders;
    }
}