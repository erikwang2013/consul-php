<?php

namespace Erikwang2013\Consul\Tests\Http;

use Erikwang2013\Consul\Http\Uri;
use PHPUnit\Framework\TestCase;

class UriTest extends TestCase
{
    public function testEmptyUriHasNoParts(): void
    {
        $uri = new Uri('');

        $this->assertSame('', $uri->getScheme());
        $this->assertSame('', $uri->getAuthority());
        $this->assertSame('', $uri->getHost());
        $this->assertNull($uri->getPort());
        $this->assertSame('', $uri->getPath());
        $this->assertSame('', $uri->getQuery());
        $this->assertSame('', $uri->getFragment());
        $this->assertSame('', (string) $uri);
    }

    public function testAuthorityIsEmptyWithoutHost(): void
    {
        $uri = new Uri('/v1/kv/app?recurse=1');

        $this->assertSame('', $uri->getAuthority());
        $this->assertSame('/v1/kv/app?recurse=1', (string) $uri);
    }

    public function testWithSchemeLowercasesAndIsImmutable(): void
    {
        $uri = new Uri('http://consul.local:8500/v1/kv');
        $changed = $uri->withScheme('HTTPS');

        $this->assertSame('https', $changed->getScheme());
        $this->assertSame('https://consul.local:8500/v1/kv', (string) $changed);
        $this->assertSame('http', $uri->getScheme());
        $this->assertSame('http://consul.local:8500/v1/kv', (string) $uri);
    }

    public function testWithUserInfo(): void
    {
        $uri = new Uri('http://consul.local:8500/v1/kv');

        $this->assertSame('user:secret@consul.local:8500', $uri->withUserInfo('user', 'secret')->getAuthority());
        $this->assertSame('user@consul.local:8500', $uri->withUserInfo('user')->getAuthority());
        $this->assertSame('', $uri->getUserInfo());
    }

    public function testWithHostLowercases(): void
    {
        $uri = new Uri('http://consul.local:8500/v1/kv');
        $changed = $uri->withHost('CONSUL.internal');

        $this->assertSame('consul.internal', $changed->getHost());
        $this->assertSame('consul.internal:8500', $changed->getAuthority());
        $this->assertSame('consul.local', $uri->getHost());
    }

    public function testWithHostOnHostlessUriBuildsAuthority(): void
    {
        $this->assertSame('consul.local', (new Uri('/v1/kv'))->withHost('consul.local')->getAuthority());
    }

    public function testWithPortAddsAndRemovesPort(): void
    {
        $uri = new Uri('http://consul.local/v1/kv');

        $this->assertSame('consul.local:8501', $uri->withPort(8501)->getAuthority());
        $this->assertNull($uri->withPort(8501)->withPort(null)->getPort());
        $this->assertSame('consul.local', $uri->withPort(8501)->withPort(null)->getAuthority());
    }

    public function testWithFragmentStripsLeadingHash(): void
    {
        $uri = new Uri('http://consul.local:8500/v1/kv');

        $this->assertSame('frag', $uri->withFragment('#frag')->getFragment());
        $this->assertSame('http://consul.local:8500/v1/kv#frag', (string) $uri->withFragment('#frag'));
        $this->assertSame('', $uri->getFragment());
    }

    public function testWithPortRejectsOutOfRangePorts(): void
    {
        $uri = new Uri('http://consul.local/v1/kv');
        foreach ([0, -1, 65536] as $port) {
            try {
                $uri->withPort($port);
                $this->fail("withPort({$port}) 应当抛出 InvalidArgumentException");
            } catch (\InvalidArgumentException $e) {
                $this->assertStringContainsString('非法的端口', $e->getMessage());
            }
        }
        $this->assertSame(1, $uri->withPort(1)->getPort());
        $this->assertSame(65535, $uri->withPort(65535)->getPort());
    }

    public function testConstructorRejectsZeroPort(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('非法的端口');

        new Uri('http://consul.local:0/v1/kv');
    }
}
