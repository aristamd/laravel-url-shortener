<?php

namespace LaraCrafts\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use LaraCrafts\UrlShortener\Http\TinyUrlShortener;
use LaraCrafts\UrlShortener\Tests\Concerns\HasUrlAssertions;
use PHPUnit\Framework\TestCase;

class TinyUrlShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \LaraCrafts\UrlShortener\Http\TinyUrlShortener
     */
    protected $shortener;

    /**
     * {@inheritDoc}
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->shortener = new TinyUrlShortener(new Client);
    }

    /**
     * Test TinyURL synchronous shortening.
     *
     * @return void
     */
    public function testShorten()
    {
        try {
            $shortUrl = $this->shortener->shorten('https://google.com');
            fwrite(STDERR, "Shortened URL: $shortUrl\n");
            $this->assertValidUrl($shortUrl);
            if (empty($shortUrl) || !filter_var($shortUrl, FILTER_VALIDATE_URL)) {
                $this->fail('Shortened URL is not valid: ' . var_export($shortUrl, true));
            }
            $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
        } catch (\Throwable $e) {
            fwrite(STDERR, "Exception in testShorten: " . $e->getMessage() . "\n");
            $this->fail('Exception thrown: ' . $e->getMessage());
        }
    }

    /**
     * Test TinyURL asynchronous shortening.
     *
     * @return void
     */
    public function testShortenAsync()
    {
        try {
            $promise = $this->shortener->shortenAsync('https://google.com');
            $shortUrl = $promise->wait();
            fwrite(STDERR, "Shortened URL (async): $shortUrl\n");
            $this->assertInstanceOf(PromiseInterface::class, $promise);
            $this->assertValidUrl($shortUrl);
            $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
        } catch (\Throwable $e) {
            fwrite(STDERR, "Exception in testShortenAsync: " . $e->getMessage() . "\n");
            $this->fail('Exception thrown: ' . $e->getMessage());
        }
    }
}
