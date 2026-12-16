<?php

namespace UserAgentParser\Provider\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\RequestException as GuzzleHttpException;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use UserAgentParser\Exception;
use UserAgentParser\Provider\AbstractProvider;

/**
 * Abstraction for all HTTP providers.
 *
 * @author Martin Keckeis <martin.keckeis1@gmail.com>
 * @license MIT
 */
abstract class AbstractHttpProvider extends AbstractProvider
{
    /**
     * @var Client
     */
    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * @return Client
     */
    public function getClient()
    {
        return $this->client;
    }

    /**
     * @throws Exception\RequestException
     *
     * @return Response
     */
    protected function getResponse(RequestInterface $request)
    {
        try {
            // @var $response \GuzzleHttp\Psr7\Response
            $response = $this->getClient()->send($request);
        } catch (GuzzleHttpException $ex) {
            throw new Exception\RequestException('Could not get valid response from "' . $request->getUri() . '"', 0, $ex);
        }

        if ($response->getStatusCode() !== 200) {
            throw new Exception\RequestException('Could not get valid response from "' . $request->getUri() . '". Status code is: "' . $response->getStatusCode() . '"');
        }

        return $response;
    }

    /**
     * The 4xx/5xx response behind a failed request, if the server sent one.
     *
     * BadResponseException carries the response in Guzzle 7 and 8 alike;
     * Guzzle 8 removed hasResponse()/getResponse() from RequestException.
     */
    protected function getErrorResponse(Exception\RequestException $ex): ?ResponseInterface
    {
        $previous = $ex->getPrevious();

        return $previous instanceof BadResponseException ? $previous->getResponse() : null;
    }
}
