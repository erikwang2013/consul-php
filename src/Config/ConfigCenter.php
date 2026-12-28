<?php

declare(strict_types=1);

namespace Erikwang2013\Consul\Config;

use Erikwang2013\Consul\Api\Kv;
use Erikwang2013\Consul\Exception\NotFoundException;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\SimpleCache\CacheInterface;

class ConfigCenter
{
    private Kv $kv;
    private ?CacheInterface $cache;
    private ?int $cacheTtl;
    private ?EventDispatcherInterface $eventDispatcher;

    public function __construct(
        Kv $kv,
        ?CacheInterface $cache = null,
        ?int $cacheTtl = 300,
        ?EventDispatcherInterface $eventDispatcher = null
    ) {
        $this->kv = $kv;
        $this->cache = $cache;
        $this->cacheTtl = $cacheTtl ?? 300;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function get(string $key, $default = null): mixed
    {
        $cacheKey = self::cacheKey($key);

        if ($this->cache) {
            $cached = $this->cache->get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        try {
            $result = $this->kv->get($key);
        } catch (NotFoundException) {
            // Consul 对不存在的键返回 404（传输层转成 NotFoundException），这才是"键不存在"的正常路径
            return $default;
        }

        // 兜底：传输层返回空结果时 Kv::get() 也会给出 null
        if ($result === null) {
            return $default;
        }

        $raw = $result['Value'] ?? '';
        if (!is_string($raw)) {
            return $default;
        }
        $decoded = base64_decode($raw, true);
        if ($decoded === false) {
            return $default;
        }
        $value = $decoded;

        if ($this->cache) {
            $this->cache->set($cacheKey, $value, $this->cacheTtl);
        }

        return $value;
    }

    public function namespace(string $prefix): array
    {
        $cacheKey = self::namespaceCacheKey($prefix);

        if ($this->cache) {
            $cached = $this->cache->get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        try {
            $result = $this->kv->all($prefix);
        } catch (NotFoundException) {
            // 前缀下没有任何键时 Consul 返回 404，语义等同"空命名空间"
            $result = [];
        }

        $config = [];

        foreach ($result as $item) {
            if (!is_array($item)) {
                continue;
            }
            $key = $item['Key'] ?? '';
            if (!is_string($key)) {
                continue;
            }
            $config[$key] = $this->kv->decodeValue($item);
        }

        if ($this->cache) {
            $this->cache->set($cacheKey, $config, $this->cacheTtl);
        }

        return $config;
    }

    public function set(string $key, string $value): bool
    {
        $ok = $this->kv->put($key, $value);
        if ($ok) {
            $this->invalidate($key);
        }
        return $ok;
    }

    public function delete(string $key): bool
    {
        $ok = $this->kv->delete($key);
        if ($ok) {
            $this->invalidate($key);
        }
        return $ok;
    }

    private function invalidate(string $key): void
    {
        if (!$this->cache) {
            return;
        }

        $this->cache->delete(self::cacheKey($key));

        $prefix = '';
        foreach (explode('/', $key) as $part) {
            $prefix = $prefix === '' ? $part : $prefix . '/' . $part;
            // "app" 与 "app/" 是不同的前缀（后者不会命中 apple），两种键都要清
            $this->cache->delete(self::namespaceCacheKey($prefix));
            $this->cache->delete(self::namespaceCacheKey($prefix . '/'));
        }
    }

    /** PSR-16 保留 `{}()/\@:`，原样拼进缓存键会被严格实现拒绝，变量部分统一编码。 */
    private static function cacheKey(string $key): string
    {
        return 'consul.config.' . rawurlencode($key);
    }

    private static function namespaceCacheKey(string $prefix): string
    {
        return 'consul.config.ns.' . rawurlencode($prefix);
    }

    public function watch(string $prefix): Watcher
    {
        return new Watcher(
            $this->kv,
            $prefix,
            $this->eventDispatcher
        );
    }
}
