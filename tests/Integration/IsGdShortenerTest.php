<?php

namespace LaraCrafts\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use LaraCrafts\UrlShortener\Http\IsGdShortener;
use LaraCrafts\UrlShortener\Tests\Concerns\HasUrlAssertions;
use PHPUnit\Framework\TestCase;

class IsGdShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \LaraCrafts\UrlShortener\Http\IsGdShortener
     */
    protected $shortener;

    /**
     * {@inheritDoc}
     */
    public function setUp(): void
    {
        parent::setUp();
        // Use the real Guzzle client for integration
        $client = new Client();
        $this->shortener = new IsGdShortener($client, 'https://is.gd', false);
    }

    /**
     * Test Is.gd synchronous shortening.
     *
     * @return void
     */
    public function testShorten()
    {
        $originalUrl = 'https://google.com';
        $shortUrl = $this->shortener->shorten($originalUrl);

        $this->assertValidUrl($shortUrl);
        $this->assertStringStartsWith('https://is.gd/', $shortUrl);

        // Check that the short URL redirects to the original URL
        $client = new Client(['allow_redirects' => false]);
        $response = $client->request('GET', $shortUrl, ['allow_redirects' => false]);
        $this->assertTrue($response->hasHeader('Location'));
        $this->assertSame($originalUrl, $response->getHeaderLine('Location'));
    }

    /**
     * Test Is.gd asynchronous shortening.
     *
     * @return void
     */
    public function testShortenAsync()
    {
        $originalUrl = 'https://google.com';
        $promise = $this->shortener->shortenAsync($originalUrl);

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
        $this->assertStringStartsWith('https://is.gd/', $shortUrl);

        // Check that the short URL redirects to the original URL
        $client = new Client(['allow_redirects' => false]);
        $response = $client->request('GET', $shortUrl, ['allow_redirects' => false]);
        $this->assertTrue($response->hasHeader('Location'));
        $this->assertSame($originalUrl, $response->getHeaderLine('Location'));
    }
}
