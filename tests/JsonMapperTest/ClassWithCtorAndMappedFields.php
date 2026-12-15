<?php

class ClassWithCtorAndMappedFields
{
    private $ctorReason;
    private $ctorRequest;
    private $ctorResponse;
    private $requestProperty;

    /**
     * @maps response
     */
    public $responseProperty;

    public function __construct($reason, $request, $response)
    {
        $this->ctorReason = $reason;
        $this->ctorRequest = $request;
        $this->ctorResponse = $response;
    }

    /**
     * @maps request
     */
    public function setRequestProperty($requestProperty)
    {
        $this->requestProperty = $requestProperty;
    }

    public function getRequestProperty()
    {
        return $this->requestProperty;
    }

    public function getReason()
    {
        return $this->ctorReason;
    }

    public function getRequest()
    {
        return $this->ctorRequest;
    }

    public function getResponse()
    {
        return $this->ctorResponse;
    }
}
