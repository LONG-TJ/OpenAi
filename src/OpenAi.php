<?php

namespace ltj\openai;

use Exception;

class OpenAi
{
    private array  $headers;
    private array  $contentTypes;
    private int    $timeout  = 0;
    private object $stream_method;
    private string $baseUrl  = "";
    private string $proxy    = "";
    private array  $curlInfo = [];

    public function __construct($OPENAI_API_KEY)
    {
        $this->contentTypes = [
            "application/json" => "Content-Type: application/json",
            "multipart/form-data" => "Content-Type: multipart/form-data",
        ];

        $this->headers = [
            $this->contentTypes["application/json"],
            "Authorization: Bearer $OPENAI_API_KEY",
        ];
    }

    public function getCURLInfo()
    {
        return $this->curlInfo;
    }

    /**
     * @param        $opts
     * @param  null  $stream
     * @return bool|string
     */
    public function chatCompletions($opts, $stream = null)
    {
        if ($stream != null && array_key_exists('stream', $opts)) {
            if (!$opts['stream']) {
                throw new Exception(
                    'Please provide a stream function.'
                );
            }

            $this->stream_method = $stream;
        }

        $url = Url::chatCompletionsUrl();
        $this->baseUrl($url);

        return $this->sendRequest($url, 'POST', $opts);
    }

    /**
     * @param        $opts
     * @return bool|string
     */
    public function contextCreate($opts)
    {
        $url = Url::contextCreateUrl();
        $this->baseUrl($url);

        return $this->sendRequest($url, 'POST', $opts);
    }

    /**
     * @param        $opts
     * @param  null  $stream
     * @return bool|string
     */
    public function contextChatCompletions($opts, $stream = null)
    {
        if ($stream != null && array_key_exists('stream', $opts)) {
            if (!$opts['stream']) {
                throw new Exception(
                    'Please provide a stream function.'
                );
            }

            $this->stream_method = $stream;
        }

        $url = Url::contextChatCompletionsUrl();
        $this->baseUrl($url);

        return $this->sendRequest($url, 'POST', $opts);
    }

    public function setBaseURL(string $baseUrl)
    {
        if ($baseUrl) {
            $this->baseUrl = $baseUrl;
        }
    }

    private function sendRequest(string $url, string $method, array $opts = [])
    {
        $post_fields = json_encode($opts);

        if (array_key_exists('file', $opts) || array_key_exists('image', $opts)) {
            $this->headers[0] = $this->contentTypes["multipart/form-data"];
            $post_fields = $opts;
        } else {
            $this->headers[0] = $this->contentTypes["application/json"];
        }

        $curl_info = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_POSTFIELDS     => $post_fields,
            CURLOPT_HTTPHEADER     => $this->headers,
        ];

        if ('https' == substr($url, 0, 5)) {
            $curl_info[CURLOPT_SSL_VERIFYPEER] = false;
            $curl_info[CURLOPT_SSL_VERIFYHOST] = false;
        }

        if ($opts == []) {
            unset($curl_info[CURLOPT_POSTFIELDS]);
        }

        if (!empty($this->proxy)) {
            $curl_info[CURLOPT_PROXY] = $this->proxy;
        }

        if (array_key_exists('stream', $opts) && $opts['stream']) {
            $curl_info[CURLOPT_WRITEFUNCTION] = $this->stream_method;
        }

        $curl = curl_init();

        curl_setopt_array($curl, $curl_info);
        $response = curl_exec($curl);

        $this->curlInfo = curl_getinfo($curl);

        $error = curl_error($curl);
        curl_close($curl);

        if (!$response) {
            throw new Exception($error);
        }

        return $response;
    }

    public function setTimeout(int $timeout)
    {
        $this->timeout = $timeout;
    }

    public function setProxy(string $proxy)
    {
        if ($proxy && strpos($proxy, '://') === false) {
            $proxy = 'https://' . $proxy;
        }

        $this->proxy = $proxy;
    }

    private function baseUrl(string &$url)
    {
        if ($this->baseUrl) {
            $url = str_replace(Url::ORIGIN, $this->baseUrl, $url);
        }
    }
}
