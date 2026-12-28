<?php

declare(strict_types=1);

namespace Erikwang2013\Consul\Client;

use Erikwang2013\Consul\Api\Acl;
use Erikwang2013\Consul\Api\Agent;
use Erikwang2013\Consul\Api\Catalog;
use Erikwang2013\Consul\Api\ConfigEntry;
use Erikwang2013\Consul\Api\Connect;
use Erikwang2013\Consul\Api\Coordinate;
use Erikwang2013\Consul\Api\DiscoveryChain;
use Erikwang2013\Consul\Api\Event;
use Erikwang2013\Consul\Api\ExportedService;
use Erikwang2013\Consul\Api\Health;
use Erikwang2013\Consul\Api\Kv;
use Erikwang2013\Consul\Api\Operator;
use Erikwang2013\Consul\Api\Peering;
use Erikwang2013\Consul\Api\Query;
use Erikwang2013\Consul\Api\Session;
use Erikwang2013\Consul\Api\Snapshot;
use Erikwang2013\Consul\Api\Status;
use Erikwang2013\Consul\Api\Txn;
use Erikwang2013\Consul\Config\ConfigCenter;
use Erikwang2013\Consul\Exception\ConsulException;
use Erikwang2013\Consul\Http\CurlClient;
use Erikwang2013\Consul\Http\RequestFactory as HttpRequestFactory;
use Erikwang2013\Consul\Http\StreamFactory as HttpStreamFactory;
use Erikwang2013\Consul\Service\Discovery;
use Erikwang2013\Consul\Service\Registry;
use Erikwang2013\Consul\Support\Boolean;
use Erikwang2013\Consul\Transport\Psr18Transport;
use Erikwang2013\Consul\Transport\TransportInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * @property Kv $kv
 * @property Agent $agent
 * @property Catalog $catalog
 * @property Health $health
 * @property Session $session
 * @property Acl $acl
 * @property Event $event
 * @property Status $status
 * @property Coordinate $coordinate
 * @property Operator $operator
 * @property Snapshot $snapshot
 * @property Txn $txn
 * @property ConfigEntry $configEntry
 * @property Connect $connect
 * @property Query $query
 * @property Peering $peering
 * @property DiscoveryChain $discoveryChain
 * @property ExportedService $exportedService
 */
class ConsulClient
{
    private TransportInterface $transport;

    private ?Kv $kv = null;
    private ?Agent $agent = null;
    private ?Catalog $catalog = null;
    private ?Health $health = null;
    private ?Session $session = null;
    private ?Acl $acl = null;
    private ?Event $event = null;
    private ?Status $status = null;
    private ?Coordinate $coordinate = null;
    private ?Operator $operator = null;
    private ?Snapshot $snapshot = null;
    private ?Txn $txn = null;
    private ?ConfigEntry $configEntry = null;
    private ?Connect $connect = null;
    private ?Query $query = null;
    private ?Peering $peering = null;
    private ?DiscoveryChain $discoveryChain = null;
    private ?ExportedService $exportedService = null;
    private ?Registry $serviceRegistry = null;
    private ?Discovery $serviceDiscovery = null;
    private ?ConfigCenter $configCenter = null;

    private ?CacheInterface $cache = null;
    private ?EventDispatcherInterface $eventDispatcher = null;
    private ?int $cacheTtl = null;

    public function __construct(
        array $config = [],
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        ?LoggerInterface $logger = null,
        ?CacheInterface $cache = null,
        ?EventDispatcherInterface $eventDispatcher = null
    ) {
        $baseUri = $config['base_uri'] ?? 'http://127.0.0.1:8500';
        $token = $config['token'] ?? null;
        $cacheTtl = is_array($config['cache'] ?? null) ? ($config['cache']['ttl'] ?? null) : null;
        if ($cacheTtl !== null && !is_numeric($cacheTtl)) {
            throw new InvalidArgumentException('config.cache.ttl 必须为数字');
        }
        $this->cacheTtl = $cacheTtl !== null ? (int) $cacheTtl : null;

        if ($httpClient === null) {
            $httpClient = $this->discoverHttpClient($config['timeout'] ?? []);
        }
        if ($requestFactory === null) {
            $requestFactory = $this->discoverRequestFactory();
        }
        if ($streamFactory === null) {
            $streamFactory = $this->discoverStreamFactory();
        }

        $this->transport = new Psr18Transport(
            $httpClient,
            $requestFactory,
            $streamFactory,
            $baseUri,
            $token,
            $logger,
            (int) ($config['retry']['times'] ?? 0),
            (int) ($config['retry']['delay_ms'] ?? 50),
            Boolean::isTrue($config['allow_insecure'] ?? false)
        );

        $this->cache = $cache;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function __get(string $name): mixed
    {
        return match ($name) {
            'kv'        => $this->kv ??= new Kv($this->transport),
            'agent'     => $this->agent ??= new Agent($this->transport),
            'catalog'   => $this->catalog ??= new Catalog($this->transport),
            'health'    => $this->health ??= new Health($this->transport),
            'session'   => $this->session ??= new Session($this->transport),
            'acl'       => $this->acl ??= new Acl($this->transport),
            'event'     => $this->event ??= new Event($this->transport),
            'status'    => $this->status ??= new Status($this->transport),
            'coordinate' => $this->coordinate ??= new Coordinate($this->transport),
            'operator'  => $this->operator ??= new Operator($this->transport),
            'snapshot'  => $this->snapshot ??= new Snapshot($this->transport),
            'txn'       => $this->txn ??= new Txn($this->transport),
            'configEntry' => $this->configEntry ??= new ConfigEntry($this->transport),
            'connect'   => $this->connect ??= new Connect($this->transport),
            'query'     => $this->query ??= new Query($this->transport),
            'peering'   => $this->peering ??= new Peering($this->transport),
            'discoveryChain' => $this->discoveryChain ??= new DiscoveryChain($this->transport),
            'exportedService' => $this->exportedService ??= new ExportedService($this->transport),
            default     => throw new ConsulException("Unknown API module: {$name}"),
        };
    }

    public function serviceRegistry(): Registry
    {
        return $this->serviceRegistry ??= new Registry($this->__get('agent'));
    }

    public function serviceDiscovery(): Discovery
    {
        return $this->serviceDiscovery ??= new Discovery($this->__get('health'), $this->cache, $this->cacheTtl);
    }

    public function configCenter(): ConfigCenter
    {
        return $this->configCenter ??= new ConfigCenter(
            $this->__get('kv'),
            $this->cache,
            $this->cacheTtl,
            $this->eventDispatcher
        );
    }

    /**
     * @return mixed
     */
    private function discover(string $class, string $method, string $errorMessage)
    {
        if (class_exists($class)) {
            return $class::$method();
        }

        throw new RuntimeException($errorMessage);
    }

    /**
     * 优先用 php-http/discovery 找到的 PSR-18 实现（Guzzle、Swoole 适配器等），
     * 找不到就退回内置 cURL 客户端——原生 PHP 下零额外依赖也能跑。
     */
    /**
     * @param array<string, mixed>|int|float|string $timeout 内置客户端使用的超时。
     *        数组形如 ['connect' => 3.0, 'total' => 30.0]；直接给数字则视为总超时（秒）。
     */
    private function discoverHttpClient($timeout = []): ClientInterface
    {
        if (is_int($timeout) || is_float($timeout) || (is_string($timeout) && is_numeric($timeout))) {
            $timeout = ['total' => (float) $timeout];
        }
        if (!is_array($timeout)) {
            throw new InvalidArgumentException('config.timeout 需要是数组（connect / total）或数字（总超时秒数）');
        }

        try {
            return $this->discover(
                'Http\Discovery\Psr18ClientDiscovery',
                'find',
                'No PSR-18 HTTP client found.'
            );
        } catch (Throwable $e) {
            if (extension_loaded('curl')) {
                // 总超时默认 0：Consul 阻塞查询会按 wait 持有连接，设小了长轮询必然降级
                return new CurlClient(
                    (float) ($timeout['connect'] ?? 3.0),
                    (float) ($timeout['total'] ?? 0.0)
                );
            }

            throw new RuntimeException(
                '没有可用的 PSR-18 HTTP 客户端：请安装 guzzlehttp/guzzle，启用 curl 扩展以使用内置客户端，或手动注入。',
                0,
                $e
            );
        }
    }

    private function discoverRequestFactory(): RequestFactoryInterface
    {
        try {
            return $this->discover(
                'Http\Discovery\Psr17FactoryDiscovery',
                'findRequestFactory',
                'No PSR-17 request factory found.'
            );
        } catch (Throwable) {
            return new HttpRequestFactory();
        }
    }

    private function discoverStreamFactory(): StreamFactoryInterface
    {
        try {
            return $this->discover(
                'Http\Discovery\Psr17FactoryDiscovery',
                'findStreamFactory',
                'No PSR-17 stream factory found.'
            );
        } catch (Throwable) {
            return new HttpStreamFactory();
        }
    }
}
