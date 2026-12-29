# erikwang2013/consul-php

[中文](../../../README.md) · [English](../en/README.md) · [日本語](../ja/README.md) · [한국어](../ko/README.md) · [Deutsch](../de/README.md) · **Français** · [Español](../es/README.md) · [Português](../pt/README.md) · [Русский](../ru/README.md) · [العربية](../ar/README.md) · [हिन्दी](../hi/README.md) · [বাংলা](../bn/README.md) · [Bahasa Indonesia](../id/README.md)

<img src="./images/pet.svg" alt="Consu, la mascotte du projet consul-php" width="320">

Client Consul pour PHP, couvrant intégralement l'API HTTP v1 de Consul, avec un accent sur l'enregistrement et la découverte de services ainsi que sur le centre de configuration. Le paquet cœur ne dépend d'aucun framework et embarque les adaptateurs Laravel / Hyperf / webman / ThinkPHP / Yii2 / Yii3 : un seul `composer require` suffit pour l'utiliser avec n'importe quel framework.

PHP 8.0+ · PSR-18/PSR-3/PSR-14/PSR-16 · aucune dépendance à un framework

> **Consu, la mascotte du projet** —— un petit assistant de registre qui ne se nourrit que de heartbeats et ne tombe jamais : ses antennes sont les heartbeats du contrôle de santé, la ligne de pouls sur sa poitrine est l'état des services, et un Token ACL est accroché à sa ceinture. Lancez `composer pet` dans le terminal pour l'invoquer ; voir la section « Consu, la mascotte du projet ».

---

## Présentation du projet

| | |
|---|---|
| **Quoi** | Un client de l'API HTTP v1 de Consul écrit en pur PHP : double point d'entrée synchrone + Promise, 18 modules API, 3 surcouches de haut niveau |
| **Quel problème** | Permettre à une application PHP d'utiliser Consul pour l'enregistrement et la découverte de services ainsi que la mise à jour à chaud de la configuration, sans réécrire un client pour chaque framework |
| **Comment l'utiliser** | `composer require erikwang2013/consul-php` : le paquet cœur ne dépend d'aucun framework, les adaptateurs sont intégrés et découverts automatiquement |
| **Frameworks pris en charge** | Laravel · Hyperf · webman · ThinkPHP · Yii2 · Yii3 —— API strictement identique, seule change la façon d'obtenir `$client` |
| **Contrat de dépendances** | Uniquement des interfaces PSR (PSR-18/17/16/14/3) : client HTTP, cache, journalisation et distributeur d'événements sont interchangeables |
| **Assurance qualité** | PHP 8.0 – 8.6 · 634 tests unitaires · PHPStan niveau 5 · PHP CS Fixer (PSR-12) |

### Capacités clés

- **Enregistrement et découverte de services** —— quatre modes de contrôle de santé : TTL / HTTP / TCP / gRPC ; healthyInstances / selectInstance ; répartition de charge RoundRobin, Random ou personnalisée ; surveillance des entrées et sorties d'instances
- **Centre de configuration** —— lecture-écriture KV, arbre d'espaces de noms, accélération par cache PSR-16 ; la mise à jour à chaud privilégie le blocking query (long polling) et bascule automatiquement sur une interrogation périodique en cas d'erreur réseau, puis revient au long polling après 5 succès consécutifs
- **Exploitation du cluster** —— verrous distribués Session, suite ACL complète (Token / Policy / Role / AuthMethod), Status / Operator / Coordinate / Snapshot / Event
- **Fiabilité** —— hiérarchie d'exceptions unifiée, journalisation PSR-3 (repli sur NullLogger), notification à double canal par événements PSR-14, normalisation des erreurs de la couche de transport

---

## Navigation dans la documentation

| Documentation | Lien |
|------|------|
| **Structure du projet** | voir ci-dessous |
| **Architecture** | voir ci-dessous · [architecture.svg](./images/architecture.svg) |
| **Conception fonctionnelle** | voir ci-dessous · [features.svg](./images/features.svg) |
| **Cycle de vie** | voir ci-dessous · [lifecycle.svg](./images/lifecycle.svg) |
| **Mascotte du projet** | [Consu](./images/pet.svg) |
| **README multilingue** | [docs/i18n/](../../i18n/) · [中文](../../../README.md) · [English](../en/README.md) · [日本語](../ja/README.md) · [한국어](../ko/README.md) · [Deutsch](../de/README.md) · **Français** · [Español](../es/README.md) · [Português](../pt/README.md) · [Русский](../ru/README.md) · [العربية](../ar/README.md) · [हिन्दी](../hi/README.md) · [বাংলা](../bn/README.md) · [Bahasa Indonesia](../id/README.md) |
| **Sommaire de la documentation** | [docs/README.md](../../README.md) |
| **Intégration Laravel** | voir ci-dessous « Laravel » |
| **Intégration Hyperf** | voir ci-dessous « Hyperf » |
| **Intégration webman** | voir ci-dessous « webman » |
| **Intégration ThinkPHP** | voir ci-dessous « ThinkPHP » |
| **Intégration Yii2** | voir ci-dessous « Yii2 » |
| **Intégration Yii3** | voir ci-dessous « Yii3 » |

---

## Structure du projet

```
consul-php/
├── src/
│   ├── Client/                      # Point d'entrée du client
│   │   ├── ConsulClient.php         # Entrée synchrone : __get distribue les modules API et les surcouches
│   │   ├── ConsulAsyncClient.php    # Client à exécution différée par Promise
│   │   └── Promise.php              # Implémentation Promise légère
│   ├── Api/                         # Modules de l'API HTTP v1 de Consul (18)
│   │   ├── Agent.php                # Membres, informations locales, mode maintenance, join / leave
│   │   ├── Catalog.php              # Catalogue services et nœuds : enregistrement, désenregistrement, requêtes
│   │   ├── Health.php               # Contrôle de santé : service / nœud / filtrage par état
│   │   ├── Kv.php                   # Lecture-écriture KV, listage hiérarchique, octets bruts, verrou par session
│   │   ├── Session.php              # Sessions (base des verrous distribués) : création, renouvellement, destruction
│   │   ├── Acl.php                  # Token / Policy / Role / AuthMethod
│   │   ├── Event.php                # Événements utilisateur : fire / list
│   │   ├── Status.php               # État du cluster : leader / peers
│   │   ├── Coordinate.php           # Coordonnées réseau : datacenters / nodes
│   │   ├── Operator.php             # Exploitation Raft / Autopilot / Keyring
│   │   ├── Snapshot.php             # Sauvegarde et restauration par snapshot (flux binaire)
│   │   ├── Txn.php                  # Transactions : multi-clés atomique / CAS par lots
│   │   ├── ConfigEntry.php          # Entrées de configuration : mesh / gateway / service-intentions
│   │   ├── Connect.php              # Chaîne d'autorisation service mesh (intentions)
│   │   ├── Query.php                # Requêtes préparées : basculement / découverte de proximité
│   │   ├── Peering.php              # Peering de clusters
│   │   ├── DiscoveryChain.php       # Discovery chain mesh : résolution routage / répartition / bascule
│   │   ├── ExportedService.php      # Export & import de services entre partitions / peerings
│   ├── Service/                     # Enregistrement et découverte de services
│   │   ├── Registry.php             # register / heartbeat / heartbeatFail / deregister
│   │   ├── Discovery.php            # healthyInstances / selectInstance / watch / stop
│   │   └── LoadBalancer/            # RoundRobin, Random, LoadBalancerInterface
│   ├── Config/                      # Centre de configuration
│   │   ├── ConfigCenter.php         # get / namespace / set / delete / watch
│   │   ├── Watcher.php              # Mise à jour à chaud : long polling + repli périodique + reprise
│   │   └── ConfigChangedEvent.php   # Événement PSR-14 de changement de configuration
│   ├── Transport/                   # Couche de transport
│   │   ├── TransportInterface.php   # Contrat de transport (avec getRaw / putRaw / getWithHeaders)
│   │   └── Psr18Transport.php       # Implémentation PSR-18 : Token, décodage, mapping des exceptions
│   ├── Http/                        # PSR-7/17/18 intégré (client cURL, repli sans Guzzle)
│   ├── Support/                     # Consu en version terminal (Pet::art / Pet::say)
│   ├── Exception/                   # Hiérarchie d'exceptions (ConsulException et ses sous-classes, 7)
│   └── Integration/                 # Adaptateurs de framework (intégrés, découverts automatiquement)
│       ├── ClientFactory.php        # Assemblage automatique des dépendances PSR
│       ├── Laravel/                 # ServiceProvider + Facade + config/consul.php
│       ├── Hyperf/                  # ConfigProvider + fabrique de clients coroutine + config
│       ├── Webman/                  # Installation du plugin (Install) + config/app.php
│       ├── Thinkphp/                # ConsulService + config/consul.php
│       ├── Yii2/                    # Composant + Bootstrap + config/consul.php
│       ├── Yii3/                    # config-plugin (di.php + params.php) + fabrique de clients
│       └── Native/                  # PHP natif : enregistrement / heartbeat / désenregistrement en une ligne
├── tests/                           # Cas PHPUnit (Api / Client / Config / Exception /
│                                    #   Integration / Service / Support / Transport)
├── docs/
│   ├── images/                      # Mascotte et schémas de conception (SVG)
│   │   ├── pet.svg                  # Consu, la mascotte du projet
│   │   ├── architecture.svg         # Architecture
│   │   ├── features.svg             # Conception fonctionnelle
│   │   └── lifecycle.svg            # Cycle de vie
│   ├── i18n/                        # README en 12 langues et schémas localisés (en · ja · ko · de · fr · es · pt · ru · ar · hi · bn · id)
│   └── reports/                     # Rapports de couverture et de tests
├── scripts/i18n-svg.php             # Générateur de ressources multilingues (extract / build / verify)
├── scripts/pet.php                  # Entrée composer pet : invoquer la mascotte dans le terminal
├── composer.json                    # Dépendances et déclaration de découverte des frameworks
├── phpunit.xml.dist                 # Configuration des tests
└── phpstan.neon                     # Configuration de l'analyse statique (niveau 5)
```

---

## Aperçu des intégrations par framework

| | Laravel | Hyperf | webman | ThinkPHP | Yii2 | Yii3 |
|---|---|---|---|---|---|---|
| **Paquet d'extension** | intégré | intégré | intégré | intégré | intégré | intégré |
| **Mode d'injection** | découverte automatique + `ServiceProvider` | découverte automatique + `ConfigProvider` | `new` manuel / plugin | `bind` manuel sur le conteneur | `bootstrap` en une ligne / enregistrement `components` | `config-plugin` fusionne automatiquement `di` + `params` |
| **Accès rapide** | Facade `Consul` | annotation `#[Inject]` | — | helper `app('consul')` | `Yii::$app->consul->client` | injection de `ConsulClient` par constructeur (assemblage automatique) |
| **Emplacement de la configuration** | `config/consul.php` | `config/autoload/consul.php` | `config/plugin/erikwang2013/consul-php/app.php` | `config/consul.php` | `components.consul` de `config/web.php` | `erikwang2013/consul-php` de `config/params.php` |
| **Client HTTP** | Guzzle (PSR-18) | client coroutine Swoole | Guzzle (PSR-18) | Guzzle (PSR-18) | Guzzle / cURL intégré | PSR-18 du conteneur / cURL intégré |
| **Cache** | Laravel Cache (PSR-16) | Hyperf Cache (PSR-16) | à injecter soi-même | à injecter soi-même | à injecter soi-même (PSR-16) | PSR-16 du conteneur injecté automatiquement |
| **Exécution de la mise à jour à chaud** | commande Artisan | coroutine `AbstractProcess` | processus `Worker` | Timer / processus Swoole | processus résident / worker de file d'attente | processus résident / worker de file d'attente |
| **Écoute d'événements** | `EventServiceProvider` | Hyperf Event | — | ThinkPHP Listener | — | PSR-14 du conteneur injecté automatiquement |
| **Documentation** | [Code source](../../../src/Integration/Laravel/) | [Code source](../../../src/Integration/Hyperf/) | [Code source](../../../src/Integration/Webman/) | [Code source](../../../src/Integration/Thinkphp/) | [Code source](../../../src/Integration/Yii2/) | [Code source](../../../src/Integration/Yii3/) |

### Une même opération, plusieurs écritures

**Obtenir le client :**

| Framework | Écriture |
|------|------|
| Générique | `$client = new ConsulClient(['base_uri' => '...']);` |
| Laravel | `$client = app(ConsulClient::class);` ou `Consul::kv->get(...)` |
| Hyperf | `#[Inject] private ConsulClient $consul;` |
| webman | `$client = new ConsulClient(['base_uri' => '...']);` |
| ThinkPHP | `$client = app('consul');` |
| Yii2 | `$client = Yii::$app->consul->client;` (le contrôleur peut recevoir `ConsulClient` directement par injection) |
| Yii3 | injection de `ConsulClient` par constructeur (assemblage automatique du conteneur) |

**Enregistrement de service :**

```php
// Tous les frameworks utilisent la même API ; seule change la façon d'obtenir $client
$client->serviceRegistry()->register('my-app', '10.0.0.1', 8080, [
    'id'    => 'my-app-1',
    'tags'  => ['v1'],
    'check' => ['ttl' => '30s'],
]);
```

**Lecture de la configuration :**

```php
// API identique ; Laravel et Hyperf passent automatiquement par le cache
$dbHost = $client->configCenter()->get('app/db_host', 'default');
```

**Mode d'exécution de la mise à jour à chaud :**

| Framework | Commande / mode de démarrage | Environnement d'exécution |
|------|----------------|---------|
| Laravel | `php artisan consul:watch` | processus Artisan autonome |
| Hyperf | `ConsulWatchProcess` (démarrage automatique) | coroutine Swoole |
| webman | fork dans `onWorkerStart` | processus `Worker` |
| ThinkPHP | Timer::setInterval / Swoole Process | processus autonome |
| Yii2 | `configCenter()->watch()` dans un processus résident / un worker de file d'attente | processus PHP autonome |
| Yii3 | `configCenter()->watch()` dans un processus résident / un worker de file d'attente | processus PHP autonome |

---

## Installation

```bash
# Paquet cœur
composer require erikwang2013/consul-php

# Implémentation PSR-18 (optionnelle : sans installation, le client cURL intégré est utilisé)
composer require guzzlehttp/guzzle php-http/guzzle7-adapter php-http/discovery
```

### Intégration des frameworks

Les adaptateurs de framework sont déjà intégrés au paquet cœur, aucune installation supplémentaire n'est nécessaire. Après l'installation du paquet cœur, le framework correspondant découvre et enregistre automatiquement le service Consul :

- **Laravel** — découverte automatique de `ConsulServiceProvider`, fournit la Facade `Consul` et l'injection de dépendances
- **Hyperf** — découverte automatique de `ConfigProvider`, fournit la fabrique de clients coroutine et l'injection `#[Inject]`
- **webman** — découverte automatique du plugin, copie automatique du fichier de configuration lors de `composer install`
- **ThinkPHP** — création de `ConsulService` dans le répertoire `app/service` et enregistrement auprès de l'application
- **Yii2** — une ligne à ajouter au tableau `bootstrap` de la configuration d'application (classe `Bootstrap`) : Yii n'a pas de découverte automatique par composer, `bootstrap` est le mécanisme d'amorçage que Yii réserve officiellement aux extensions
- **Yii3** — le paquet déclare `config-plugin` : après installation, `yiisoft/config` fusionne automatiquement `di` + `params`, et l'injection par constructeur est immédiatement utilisable

---

## Démarrage rapide (générique)

```php
use Erikwang2013\Consul\Client\ConsulClient;

// Utilisation de base
$client = new ConsulClient(['base_uri' => 'http://127.0.0.1:8500']);

// Avec un Token ACL
$client = new ConsulClient([
    'base_uri' => 'http://127.0.0.1:8500',
    'token'    => 'your-consul-acl-token',
]);
```

Le Token est automatiquement ajouté à toutes les requêtes via l'en-tête `X-Consul-Token`.

### Enregistrement de service

Quatre modes de contrôle de santé sont pris en charge : TTL, HTTP, TCP et gRPC.

```php
$registry = $client->serviceRegistry();

// Mode TTL — l'application envoie elle-même les heartbeats
$registry->register('user-service', '192.168.1.10', 8080, [
    'id'    => 'user-service-1',
    'tags'  => ['v1', 'primary'],
    'meta'  => ['region' => 'cn-east'],
    'check' => [
        'ttl' => '30s',
        'deregister_critical_service_after' => '120s', // désenregistrement automatique à l'expiration du heartbeat
    ],
]);

// Mode HTTP — Consul sonde régulièrement le service
$registry->register('web', '192.168.1.10', 80, [
    'id'    => 'web-1',
    'check' => [
        'http'     => 'http://192.168.1.10:80/health',
        'interval' => '10s',
        'timeout'  => '3s',
    ],
]);

// Mode TCP
$registry->register('mysql', '192.168.1.10', 3306, [
    'check' => ['tcp' => '192.168.1.10:3306', 'interval' => '10s'],
]);

// Mode gRPC
$registry->register('grpc-svc', '192.168.1.10', 50051, [
    'check' => ['grpc' => '192.168.1.10:50051', 'interval' => '10s'],
]);

// Heartbeat (mode TTL)
$registry->heartbeat('user-service-1');

// Mise hors ligne
$registry->deregister('user-service-1');
```

### Découverte de services

Deux stratégies de répartition de charge sont intégrées : RoundRobin (par défaut) et Random.

```php
$discovery = $client->serviceDiscovery();

// Toutes les instances saines
$instances = $discovery->healthyInstances('user-service');
// [
//   ['address' => '10.0.0.1', 'port' => 8080, 'service' => 'user-service', 'id' => 'user-1', 'tags' => ['v1']],
//   ['address' => '10.0.0.2', 'port' => 8080, 'service' => 'user-service', 'id' => 'user-2', 'tags' => ['v1']],
// ]

// Sélection d'une instance par répartition de charge
$instance = $discovery->selectInstance('user-service');

// Stratégie de répartition de charge personnalisée
use Erikwang2013\Consul\Service\LoadBalancer\Random;
$discovery = new Discovery($health, loadBalancer: new Random());

// Surveillance des changements d'instances
$discovery->watch('user-service', function (array $instances) {
    // Appelé lors de l'ajout ou du retrait d'une instance
});

// Arrêter la surveillance : ne bascule que le drapeau de cette instance ; il faut donc être
// dans le même processus que watch() (les coroutines Swoole partagent la mémoire, c'est faisable)
// pour un autre processus, passez par un signal (pcntl_signal + posix_kill) ou un gestionnaire de processus ;
// une requête en cours attend au maximum un cycle de wait avant de sortir
$discovery->stop();
```

### Centre de configuration

```php
$config = $client->configCenter();

// Une seule clé
$dbHost = $config->get('app/db_host', 'localhost');

// Tout un espace de noms
$all = $config->namespace('app/');
// ['app/db_host' => 'mysql.local', 'app/redis_host' => 'redis.local', ...]

// Écriture / suppression
$config->set('app/cache_ttl', '3600');
$config->delete('app/old_key');

// Mise à jour à chaud
$watcher = $config->watch('app/');
$watcher
    ->setBlockingWait(30)   // délai d'expiration du long polling (secondes)
    ->setPollInterval(10)   // intervalle du repli périodique (secondes)
    ->onChange(function (array $updated) {
        // Callback de changement de configuration
    });
$watcher->start(); // bloquant, à placer dans un processus / une coroutine dédié
// $watcher->stop();  // ne prend effet que dans le même processus (coroutines incluses) ; depuis un autre processus, utilisez un signal — voir « Cycle de vie » ci-dessous
```

**Principe de la mise à jour à chaud :** le blocking query de Consul (long polling sur `index`) est privilégié ; en cas d'erreur réseau, le client bascule automatiquement sur une interrogation périodique, puis revient au long polling une fois la connexion rétablie. Notification à double canal : callback + EventDispatcher PSR-14.

**Stratégie de cache :** après injection d'un cache PSR-16, `get()` et `namespace()` lisent et écrivent automatiquement dans le cache. Le Watcher lit toujours les données temps réel de Consul, sans passer par le cache.

### Stockage KV

```php
$kv = $client->kv;

$kv->put('key', 'value');
$entry = $kv->get('key');              // lève NotFoundException si la clé n'existe pas (Consul renvoie 404) ; null n'arrive que si la réponse est un tableau vide
$all = $kv->all('prefix/');            // listage récursif
$keys = $kv->keys('prefix/');          // noms de clés uniquement
$keys = $kv->keys('prefix/', '/');     // listage hiérarchique par séparateur
$kv->delete('key');
```

### API de contrôle de santé

```php
$health = $client->health;

$health->service('user-service', ['passing' => true]);  // instances saines uniquement
$health->node('node-1');                                 // tous les contrôles du nœud
$health->checks('user-service');                          // tous les contrôles du service
$health->state('critical');                               // par état : passing/warning/critical
```

### Session / verrous distribués

```php
$session = $client->session;

$sess = $session->create([
    'Name'     => 'lock-session',
    'TTL'      => '30s',
    'Behavior' => 'delete',    // supprime automatiquement le KV associé à l'expiration
]);
$sessionId = $sess['ID'];

// Verrouiller une ressource
$locked = $client->kv->put('lock/resource', '1', ['acquire' => $sessionId]);

// Renouvellement / libération
$session->renew($sessionId);
$session->destroy($sessionId);
```

### ACL

```php
$acl = $client->acl;

// Token
$token = $acl->tokenCreate(['Description' => 'read-only', 'Policies' => [['Name' => 'read-policy']]]);
$acl->tokenRead($token['AccessorID']);
$acl->tokenDelete($token['AccessorID']);

// Policy
$policy = $acl->policyCreate(['Name' => 'my-policy', 'Rules' => 'node "" { policy = "read" }']);

// Role
$role = $acl->roleCreate(['Name' => 'reader', 'Policies' => [['Name' => 'my-policy']]]);

// Login/Logout
$result = $acl->login(['AuthMethod' => 'my-auth', 'BearerToken' => '...']);
$acl->logout();
```

### Client asynchrone

```php
use Erikwang2013\Consul\Client\ConsulAsyncClient;

$client = new ConsulAsyncClient(['base_uri' => 'http://127.0.0.1:8500']);

$promise = $client->wrap(fn() => $client->kv->get('key'));

$promise
    ->then(fn($result) => print_r($result))
    ->catch(fn(\Throwable $e) => log_error($e));

$value = $promise->wait(); // récupération bloquante du résultat
```

**Remarque :** le client asynchrone repose sur le modèle Promise et convient aux scénarios qui nécessitent des requêtes concurrentes. Dans un environnement coroutine Hyperf, le client HTTP par défaut suffit à obtenir une concurrence au niveau des coroutines.

---

## PHP natif (sans framework, zéro dépendance supplémentaire)

Si vous n'utilisez aucun framework et que vous ne souhaitez pas installer de bibliothèque HTTP supplémentaire, le client cURL intégré prend automatiquement le relais — prêt à l'emploi :

```php
use Erikwang2013\Consul\Client\ConsulClient;
use Erikwang2013\Consul\Integration\Native\NativeService;

$client = new ConsulClient(['base_uri' => 'http://127.0.0.1:8500']);

// Script résident : une seule ligne pour « enregistrement → heartbeat TTL → désenregistrement automatique à la sortie »
$service = NativeService::start($client->serviceRegistry(), 'my-app', '10.0.0.1', 8080, [
    'check' => ['ttl' => '30s', 'deregister_critical_service_after' => '120s'],
], heartbeatInterval: 10);

$service->serve();                       // envoie les heartbeats de façon bloquante ; avec pcntl, Ctrl+C désenregistre d'abord le service
// Vous pouvez aussi piloter la boucle vous-même : $service->heartbeat();  …  $service->stop();
```

Ordre de sélection du client HTTP : **injection manuelle** > implémentation trouvée par `php-http/discovery` (Guzzle, adaptateur coroutine Swoole, etc.) > **cURL intégré**.
L'implémentation intégrée gère elle-même le délai de connexion et le délai global (3 s / 30 s par défaut) ; elle peut être remplacée par injection :

```php
use Erikwang2013\Consul\Http\CurlClient;

$client = new ConsulClient([...], new CurlClient(connectTimeout: 1.0, timeout: 5.0));
```

---

## Guide d'intégration par framework

### Laravel

Laravel découvre automatiquement `ConsulServiceProvider`, aucun enregistrement manuel n'est nécessaire.

```bash
php artisan vendor:publish --tag=consul-config
```

Définissez `CONSUL_BASE_URI` dans `.env`, puis utilisez le client par injection de dépendances ou par Facade. L'extension Laravel injecte automatiquement le client PSR-18, le cache PSR-16, la journalisation PSR-3 et le distributeur d'événements PSR-14.

```php
// Injection de dépendances
use Erikwang2013\Consul\Client\ConsulClient;
public function show(ConsulClient $consul) { ... }

// Facade
use Consul;
$services = Consul::catalog->services();

// Mise à jour à chaud — commande Artisan
// php artisan consul:watch
```

### Hyperf

Hyperf découvre automatiquement `ConfigProvider`, aucun enregistrement manuel n'est nécessaire.

```bash
php bin/hyperf.php vendor:publish consul
```

L'extension Hyperf enregistre automatiquement `ConsulClient` dans le conteneur DI ; les requêtes HTTP utilisent par défaut le client coroutine Swoole. Il est recommandé de placer l'enregistrement du service dans un écouteur de l'événement `MainServerStart`, et d'exécuter la mise à jour à chaud dans une coroutine via `AbstractProcess`.

```php
// Injection par annotation
#[Inject]
private ConsulClient $consul;

// Enregistrement du service — événement MainServerStart
$consul->serviceRegistry()->register(...);

// Mise à jour à chaud — démarrage automatique de ConsulWatchProcess
```

### webman

webman découvre automatiquement le plugin et copie le fichier de configuration dans `config/plugin/erikwang2013/consul-php/` lors de `composer install`. webman fonctionnant en mémoire résidente, placez l'enregistrement du service dans le callback `onWorkerStart` : un seul enregistrement global suffit.

```php
// process/ConsulRegister.php
class ConsulRegister {
    public function onWorkerStart(Worker $worker): void {
        $consul = new ConsulClient(['base_uri' => getenv('CONSUL_BASE_URI')]);
        $consul->serviceRegistry()->register('webman-app', ...);
    }
}
```

### ThinkPHP

ThinkPHP ne dispose d'aucun mécanisme de découverte automatique : l'enregistrement du Service est manuel. Copiez le fichier de configuration vers `config/consul.php`, puis enregistrez `ConsulService` dans le répertoire `app/service` :

```php
// app/service/ConsulService.php
namespace app\service;

use Erikwang2013\Consul\Integration\Thinkphp\ConsulService as BaseConsulService;

class ConsulService extends BaseConsulService
{
}
```

Ou liez-le directement dans `app/AppService.php` :

```php
$this->app->bind('consul', fn() => new ConsulClient(config('consul')));

// Utilisation
$services = app('consul')->catalog->services();

// Fonction helper — app/common.php
function consul() { return app('consul'); }
```

- **Vérifié** : testé dans une application ThinkPHP 8.1 vierge — après enregistrement de `ConsulService` dans `app/service.php`, `php think service:discover` se termine normalement et la liaison `app('consul')` fonctionne ; ce paquet ne définit aucune fonction d'aide globale et n'entre donc pas en conflit avec `app()` / `env()` / `config()` de ThinkPHP

### Yii2

Yii ne dispose d'aucun mécanisme de découverte automatique par composer : on passe par le mécanisme d'amorçage que Yii réserve officiellement aux extensions — une ligne dans le tableau `bootstrap` de la configuration d'application, et `Yii::$app->consul` existe (le client est chargé à la demande, et construit une seule fois).

```php
// config/web.php
'bootstrap' => [\Erikwang2013\Consul\Integration\Yii2\Bootstrap::class],

// Pour changer la configuration, il suffit d'enregistrer le composant —— Bootstrap n'écrase pas un composant consul déjà présent
'components' => [
    'consul' => [
        'class'   => \Erikwang2013\Consul\Integration\Yii2\ConsulComponent::class,
        'baseUri' => getenv('CONSUL_BASE_URI') ?: 'http://127.0.0.1:8500',
        'token'   => getenv('CONSUL_TOKEN') ?: '',
    ],
],
```

Si vous préférez ne pas passer par Bootstrap, vous pouvez aussi fusionner le fragment de configuration de l'intégration dans la configuration de l'application (`components` et `container` sont fournis ensemble, le `ConsulClient` du conteneur et le composant ont la même source) :

```php
$config = ArrayHelper::merge($config, require __DIR__ . '/../vendor/erikwang2013/consul-php/src/Integration/Yii2/config/consul.php');
```

L'usage est strictement identique aux autres frameworks ; dans un contrôleur, l'injection directe fonctionne aussi :

```php
$client = Yii::$app->consul->client;
$client->serviceRegistry()->register('yii-app', '10.0.0.1', 8080, ['check' => ['ttl' => '30s']]);

public function actionIndex(\Erikwang2013\Consul\Client\ConsulClient $consul) { ... }
```

- **Clés de configuration** : `baseUri` / `token` / `cache` (activation et TTL) / `options` (timeout, retry, etc. ; à clé identique, c'est `options` qui l'emporte) ; pour reprendre complètement le client : `Yii::$app->consul->client = $client` (soit `setClient()`)
- **Cache** : il faut injecter soi-même une implémentation PSR-16 (`psrCache`). Le composant `cache` livré avec Yii n'est pas PSR-16 —— en cas d'absence il renvoie `false` au lieu de la valeur par défaut, et le transmettre tel quel ferait passer un « absent » pour un « trouvé »
- **Enregistrement de service** : ne le placez pas dans une requête web (il s'enregistrerait à chaque requête), mais dans une commande console personnalisée ou un processus résident ; dans un processus résident, [NativeService](../../../src/Integration/Native/NativeService.php) fournit en une ligne « enregistrement → heartbeat TTL → désenregistrement automatique à la sortie »

### Yii3

Yii3 s'appuie de bout en bout sur PSR (conteneur PSR-11 + greffon de configuration `yiisoft/config`). Le paquet déclare `config-plugin` : dès l'installation, `di.php` et `params.php` sont fusionnés automatiquement dans la configuration de l'application, sans enregistrement manuel :

```bash
composer require erikwang2013/consul-php
```

```php
// L'injection par constructeur suffit —— le client HTTP PSR-18/17, la journalisation PSR-3,
// le cache PSR-16 et le distributeur d'événements PSR-14 du conteneur sont injectés
// automatiquement ; ce qui n'est pas lié reste vide et retombe sur les valeurs par défaut
// du paquet (discovery → cURL intégré, NullLogger)
final class ServiceController
{
    public function __construct(private ConsulClient $consul) {}

    public function register(): void
    {
        $this->consul->serviceRegistry()->register('yii3-app', '10.0.0.1', 8080, ['check' => ['ttl' => '30s']]);
    }
}
```

La configuration s'écrit dans le `config/params.php` de l'application (la clé de premier niveau est le nom du paquet, comme pour les autres paquets Yii3) et écrase récursivement les valeurs par défaut du paquet :

```php
// config/params.php
return [
    'erikwang2013/consul-php' => [
        'consul' => [
            'base_uri' => 'http://127.0.0.1:8500',
            'token'    => 'acl-token',
            'cache'    => ['enable' => true, 'ttl' => 300],
        ],
    ],
];
```

- **Cache** : `yiisoft/cache` de Yii3 est lui-même PSR-16 ; dès que `Psr\SimpleCache\CacheInterface` est lié, le cache est utilisé automatiquement (le composant `cache` de Yii2 n'est pas PSR-16, les deux comportements diffèrent)
- **Un type mal lié échoue immédiatement** : si une implémentation présente dans le conteneur —— `Psr\SimpleCache\CacheInterface` par exemple —— ne satisfait pas l'interface, une `RuntimeException` est levée, au lieu d'exploser seulement au niveau de la couche de transport sur un TypeError incompréhensible
- **Changer d'implémentation** : pour reprendre complètement le client (multi-cluster, client HTTP personnalisé), redéfinissez `ConsulClient::class` dans le `config/di.php` de l'application pour écraser la définition du paquet

---

## Client HTTP personnalisé

```php
$client = new ConsulClient(
    config:          ['base_uri' => 'http://consul:8500', 'token' => 'acl-token'],
    httpClient:      $myPsr18Client,        // obligatoire ou découvert automatiquement
    requestFactory:  $myRequestFactory,      // idem
    streamFactory:   $myStreamFactory,       // idem
    logger:          $myLogger,              // PSR-3, optionnel
    cache:           $myCache,               // PSR-16, optionnel
    eventDispatcher: $myEventDispatcher,     // PSR-14, optionnel
);
```

Clés acceptées par `config` :

| Clé | Défaut | Description |
|---|---|---|
| `base_uri` | `http://127.0.0.1:8500` | le préfixe `http://` est ajouté automatiquement si le schéma manque (une valeur recopiée d'une variable d'environnement comme `127.0.0.1:8500` est donc utilisable telle quelle); seuls `http://` et `https://` sont acceptés |
| `token` | — | Token ACL, injecté dans l'en-tête `X-Consul-Token` |
| `cache.enable` / `cache.ttl` | `false` / aucun | s'appuie sur le cache PSR-16 injecté et s'applique à `Discovery::healthyInstances()` et `ConfigCenter::get()` (`cache.enable` n'est lu que par les adaptateurs de framework ; en construction manuelle, injecter un cache suffit) |
| `timeout.connect` / `timeout.total` | `3.0` / `0` (illimité) | utilisés uniquement par le client cURL intégré. **Ne réglez pas `total` en dessous de `blockingWait`**, sinon le long polling sera systématiquement considéré comme expiré et rétrogradé |
| `retry.times` / `retry.delay_ms` | `0` / `50` | nombre de tentatives et premier délai d'attente (croissance exponentielle) en cas d'échec de transport ; ne s'applique qu'aux méthodes idempotentes (GET/PUT/DELETE) |

---

## Aide-mémoire des modules API

| Propriété | Classe | Méthodes principales |
|------|-----|---------|
| `$client->kv` | `Api\Kv` | `get` `put` `delete` `all` `keys` (`put`/`delete` acceptent `cas` `flags` `acquire` `release`) |
| `$client->agent` | `Api\Agent` | `members` `self` `registerService` `deregisterService` `checks` `services` `service` `healthServiceByName` `healthServiceById` `checkRegister` `checkUpdate` `checkDeregister` `checkPass/Fail/Warn` `maintenance` `join` `forceLeave` `leave` `reload` `host` `version` `metrics` `connectAuthorize` `connectCaRoots` `connectCaLeaf` `updateToken` |
| `$client->catalog` | `Api\Catalog` | `register` `deregister` `nodes` `services` `service` `node` `nodeServices` `connect` `datacenters` `gatewayServices` |
| `$client->health` | `Api\Health` | `service` `node` `checks` `state` `connect` `ingress` (gère les valeurs multiples de `node_meta` ainsi que `stale`/`consistent`/`max_stale`) |
| `$client->session` | `Api\Session` | `create` `destroy` `renew` `info` `all` `node` |
| `$client->acl` | `Api\Acl` | `token*` `policy*` `role*` `authMethod*` `bindingRule*` `login` `logout` `bootstrap` `replication` |
| `$client->event` | `Api\Event` | `fire` `list` (gère les requêtes bloquantes `index`/`wait`) |
| `$client->status` | `Api\Status` | `leader` `peers` |
| `$client->coordinate` | `Api\Coordinate` | `datacenters` `nodes` `node` `update` |
| `$client->operator` | `Api\Operator` | `raftConfig` `raftPeer` `raftTransferLeader` `autopilotConfig` `autopilotHealth` `autopilotState` `features` `feature` `keyring` (constantes : `KEYRING_LIST` `KEYRING_INSTALL` `KEYRING_USE` `KEYRING_REMOVE`) |
| `$client->snapshot` | `Api\Snapshot` | `save` (renvoie les octets bruts du snapshot via `getRaw()`) `restore` (envoie les octets bruts via `putRaw()`) |
| `$client->txn` | `Api\Txn` | `apply` + `set` `cas` `lock` `unlock` `get` `getTree` `delete` `deleteTree` `deleteCas` `checkIndex` `checkSession` `checkNotExists` `raw` (transactions multi-clés atomiques) |
| `$client->configEntry` | `Api\ConfigEntry` | `set` `get` `list` `delete` (`service-defaults` / `proxy-defaults` / `mesh` / gateway / `service-intentions` / `exported-services`) |
| `$client->connect` | `Api\Connect` | `intentions` `intentionCreate` `intentionRead` `intentionUpdate` `intentionDelete` `intentionMatch` `intentionCheck` (chaîne d'autorisation service mesh) |
| `$client->query` | `Api\Query` | `list` `create` `read` `update` `delete` `execute` `explain` (requêtes préparées : basculement / découverte de proximité) |
| `$client->peering` | `Api\Peering` | `generateToken` `establish` `list` `read` `delete` (peering de clusters) |
| `$client->discoveryChain` | `Api\DiscoveryChain` | `read` (chaîne de découverte mesh : résultat résolu du routage / de la répartition / du basculement, gère `compile-dc` et les requêtes bloquantes) |
| `$client->exportedService` | `Api\ExportedService` | `exported` `imported` (services exportés et importés entre partitions / via peering) |

**Deux points d'API non pris en charge** : `/v1/agent/metrics/stream` et `/v1/agent/monitor` sont des interfaces de flux à connexion persistante (la première pousse des métriques, la seconde des journaux en temps réel). La couche de transport de cette bibliothèque suit un modèle requête-réponse : les exposer ne produirait que des appels bloqués indéfiniment, elles sont donc **délibérément absentes** —— si vous avez besoin de flux, adressez directement vos requêtes à l'Agent. `Agent::metrics(['format' => 'prometheus'])` renvoie `['format' => 'prometheus', 'body' => <texte brut>]`, car le format Prometheus n'est pas du JSON.

Surcouches de haut niveau :

| Méthode | Retour | Description |
|------|------|------|
| `$client->serviceRegistry()` | `Service\Registry` | enregistrement du service / heartbeat / mise hors ligne |
| `$client->serviceDiscovery()` | `Service\Discovery` | liste d'instances / répartition de charge / surveillance des changements |
| `$client->configCenter()` | `Config\ConfigCenter` | lecture-écriture de configuration / cache / mise à jour à chaud |

---

## Hiérarchie d'exceptions

Toutes les exceptions héritent de `ConsulException` (qui hérite elle-même de `RuntimeException`) :

```
ConsulException
├── ClientException           erreur de transport HTTP (échec de connexion, DNS, timeout, etc.)
├── ServerException           Consul renvoie un 5xx
└── ConsulRequestException    Consul renvoie un 4xx
    ├── NotFoundException     404
    └── AccessDeniedException 403
```

```php
try {
    $client->kv->get('key');
} catch (ClientException $e) {
    // Problème réseau
} catch (NotFoundException $e) {
    // Ressource inexistante
} catch (ConsulException $e) {
    // Autre erreur Consul
}
```

---

## Architecture

![Architecture de consul-php](./images/architecture.svg)

Les dépendances vont du haut vers le bas : chaque couche ne dépend que de l'abstraction de la couche inférieure.

- **Couche applicative / couche d'intégration** —— les adaptateurs des 6 frameworks sont intégrés au paquet cœur `src/Integration/` et découverts automatiquement par composer ; la couche applicative ne s'adresse jamais qu'à un seul point d'entrée, `ConsulClient`.
- **Client** —— `ConsulClient` expose uniformément, via `__get`, 18 modules API (`$client->kv`, `$client->health`…) et 3 surcouches de haut niveau (`serviceRegistry()` / `serviceDiscovery()` / `configCenter()`) ; `ConsulAsyncClient` fournit l'exécution différée par Promise.
- **Surcouches de haut niveau** —— `Registry` / `Discovery` / `ConfigCenter` combinent les modules API ; `Watcher` s'appuie sur le `X-Consul-Index` renvoyé par `getWithHeaders()` pour implémenter le long polling.
- **Modules API** —— un module correspond à un ensemble de points d'API Consul v1, et tout passe par le même `TransportInterface`.
- **Couche de transport** —— `Psr18Transport` se charge de l'injection du Token, du contrôle du code de statut, du décodage JSON et du mapping des exceptions ; c'est l'unique point de sortie réseau du paquet.
- **Abstraction PSR** —— le paquet ne dépend que des interfaces PSR (18/17/16/14/3) : client HTTP, cache, journalisation et distributeur d'événements sont interchangeables, avec repli automatique lorsqu'ils ne sont pas injectés.

---

## Conception fonctionnelle

![Conception fonctionnelle de consul-php](./images/features.svg)

Cartographie des capacités : enregistrement et découverte de services, centre de configuration et mise à jour à chaud, KV / contrôle de santé / verrous de session / ACL / exploitation du cluster, adaptateurs pour 6 frameworks et conception de la fiabilité. Chaque carte de capacité indique la classe d'entrée correspondante ; pour le détail des appels, voir plus haut « Démarrage rapide (générique) » et « Aide-mémoire des modules API ».

---

## Cycle de vie

![Cycle de vie de consul-php](./images/lifecycle.svg)

- **Cycle de vie d'une instance de service** —— `register()` → passing (renouvellement périodique par `heartbeat()`) → warning → critical → désenregistrement automatique ou manuel ; si le heartbeat repart, l'instance repasse de critical à passing sans réenregistrement.
- **Cycle de vie de la mise à jour à chaud** —— `watch()` lance un blocking query (30 s par défaut, avec `X-Consul-Index`) → détection de changement → callback `onChange` + `ConfigChangedEvent` ; en cas d'échec du blocage, repli automatique sur une interrogation périodique (10 s par défaut), puis **retour au long polling après 5 succès consécutifs** (le moindre échec remet le compteur à zéro).
  Les deux setters ont une borne inférieure de 1 seconde (`setBlockingWait` / `setPollInterval`, toute valeur invalide lève une `InvalidArgumentException`) —— un intervalle de 0 provoquerait une attente active sans temporisation, et un `wait` non positif ferait retomber Consul sur sa durée de rétention par défaut de 5 minutes.
  `stop()` bascule le drapeau de **cette instance** : efficace dans le même processus (coroutines Swoole incluses), mais depuis un autre processus il faut un signal (`pcntl_signal` + `posix_kill`) ou un gestionnaire de processus ; une requête en cours attend au maximum un cycle de wait avant de sortir.
- **Cycle de vie d'une requête** —— module API → `Psr18Transport` assemble la requête PSR-17 → injection de `X-Consul-Token` → envoi via PSR-18 → contrôle du code de statut → décodage JSON (`getRaw()` renvoie directement les octets bruts) → retour d'un tableau ; les 401/403/404/5xx et les échecs de transport sont mappés vers les exceptions correspondantes.

---

## Consu, la mascotte du projet

La mascotte n'est pas qu'une illustration : vous pouvez l'invoquer depuis le terminal comme depuis le code.

```bash
composer pet
```

```text
╭───────────────────────────────────────────────────────────────────────────╮
│ consul-php · un seul composer require, quatre frameworks avec heartbeat    │
╰──────┬────────────────────────────────────────────────────────────────────╯
       │
       ●
       │
   ╭───┴───╮
   │ ◕   ◕ │
   │  ╰─╯  │
   ├───────┤
   │╱╲╱╲╱╲ │
   ╰┬─────┬╯
    ╰─┬─┬─╯
```

Appelez directement `Erikwang2013\Consul\Support\Pet` depuis votre code :

```php
use Erikwang2013\Consul\Support\Pet;

echo Pet::art();                      // la mascotte seule
echo Pet::say('consul est prêt');      // bulle au-dessus de la tête + mascotte
echo Pet::art(false);                 // force le texte brut
```

Les couleurs sont déterminées automatiquement selon les capacités du terminal : en l'absence de TTY ou si `NO_COLOR` est défini, la sortie est en texte brut, pour ne pas polluer les journaux ni la sortie de CI.

Le design est cohérent avec [pet.svg](./images/pet.svg) : les antennes = le heartbeat du contrôle de santé (vert passing), les lunettes = la découverte de services, la ligne de pouls sur la poitrine = l'état des services (magenta Consul), la plaque à la ceinture = le Token ACL.

---

## Prérequis minimaux

- PHP 8.0+ (CI couvre 8.0 – 8.6, testé sur PHP 8.5 / 8.6)
- Composer
- une implémentation de client HTTP PSR-18 —— en l'absence d'injection et d'installation, repli automatique sur le client cURL intégré (extension curl requise)
- [optionnel] cache PSR-16 — mise en cache automatique par `Discovery::healthyInstances()` / `ConfigCenter::get()`
- [optionnel] Logger PSR-3 — journalisation des requêtes
- [optionnel] EventDispatcher PSR-14 — événement `ConfigChangedEvent`

## Le logiciel libre, c'est exigeant — votre soutien est bienvenu

| WeChat | Alipay |
|:---:|:---:|
| <img src="../../weixinpay.png" width="130" height="130" alt="Paiement WeChat" title="Paiement WeChat"> | <img src="../../alipay.png" width="130" height="130" alt="Alipay" title="Alipay"> |

---

## Licence

MIT

---

Cette traduction a été générée par IA ; si vous y relevez des inexactitudes, n'hésitez pas à ouvrir une Issue ou une PR.
