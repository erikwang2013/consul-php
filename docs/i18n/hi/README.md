# erikwang2013/consul-php

[中文](../../../README.md) · [English](../en/README.md) · [日本語](../ja/README.md) · [한국어](../ko/README.md) · [Deutsch](../de/README.md) · [Français](../fr/README.md) · [Español](../es/README.md) · [Português](../pt/README.md) · [Русский](../ru/README.md) · [العربية](../ar/README.md) · **हिन्दी** · [বাংলা](../bn/README.md) · [Bahasa Indonesia](../id/README.md)

<img src="./images/pet.svg" alt="consul-php परियोजना का पालतू Consu" width="320">

PHP Consul क्लाइंट, जो Consul HTTP API v1 को पूरी तरह कवर करता है और मुख्य रूप से सेवा पंजीकरण-खोज तथा कॉन्फ़िगरेशन केंद्र पर केंद्रित है। मुख्य पैकेज पर किसी फ़्रेमवर्क की निर्भरता नहीं है, Laravel / Hyperf / webman / ThinkPHP / Yii2 / Yii3 के अडैप्टर अंतर्निहित हैं — एक `composer require` और किसी भी फ़्रेमवर्क में उपयोग करें।

PHP 8.0+ · PSR-18/PSR-3/PSR-14/PSR-16 · शून्य फ़्रेमवर्क निर्भरता

> **परियोजना का पालतू Consu** —— एक ऐसा रजिस्ट्री सहायक जो केवल heartbeat खाता है और कभी डिस्कनेक्ट नहीं होता: एंटेना health check का heartbeat है, छाती की स्पंदन-रेखा सेवा की स्थिति है, और कमर पर ACL Token लटका है। टर्मिनल में `composer pet` से उसे बुला सकते हैं, विवरण नीचे "परियोजना का पालतू Consu" अनुभाग में देखें।

---

## परियोजना परिचय

| | |
|---|---|
| **यह क्या है** | शुद्ध PHP में लिखा Consul HTTP API v1 क्लाइंट: सिंक + Promise, दो एंट्री; 18 API मॉड्यूल; 3 उच्च-स्तरीय रैपर |
| **क्या समस्या हल करता है** | PHP अनुप्रयोगों को Consul से जोड़कर सेवा पंजीकरण-खोज और कॉन्फ़िगरेशन का हॉट अपडेट देना — हर फ़्रेमवर्क के लिए अलग क्लाइंट लिखने की ज़रूरत नहीं |
| **कैसे उपयोग करें** | `composer require erikwang2013/consul-php` — मुख्य पैकेज में शून्य फ़्रेमवर्क निर्भरता, फ़्रेमवर्क अडैप्टर अंतर्निहित और स्वतः खोजे जाते हैं |
| **समर्थित फ़्रेमवर्क** | Laravel · Hyperf · webman · ThinkPHP · Yii2 · Yii3 —— API पूरी तरह एक जैसा, अंतर केवल `$client` पाने के तरीके का |
| **निर्भरता नीति** | केवल PSR इंटरफ़ेस पर निर्भर (PSR-18/17/16/14/3); HTTP क्लाइंट, कैश, लॉग और इवेंट डिस्पैचर सभी बदले जा सकते हैं |
| **गुणवत्ता आश्वासन** | PHP 8.0 – 8.6 · 634 यूनिट टेस्ट · PHPStan level 5 · PHP CS Fixer (PSR-12) |

### मुख्य क्षमताएँ

- **सेवा पंजीकरण और खोज** —— TTL / HTTP / TCP / gRPC चार प्रकार के health check; healthyInstances / selectInstance; RoundRobin, Random और कस्टम लोड बैलेंसिंग; इंस्टेंस के ऑनलाइन/ऑफ़लाइन होने की निगरानी
- **कॉन्फ़िगरेशन केंद्र** —— KV पढ़ना/लिखना, namespace ट्री, PSR-16 कैश से त्वरण; हॉट अपडेट के लिए पहले blocking query लॉन्ग पोलिंग, नेटवर्क त्रुटि पर स्वतः पोलिंग पर डाउनग्रेड, लगातार 5 सफलताओं के बाद स्वतः बहाली
- **क्लस्टर संचालन** —— Session डिस्ट्रिब्यूटेड लॉक, पूरा ACL सेट (Token / Policy / Role / AuthMethod), Status / Operator / Coordinate / Snapshot / Event
- **विश्वसनीयता** —— एकीकृत अपवाद प्रणाली, PSR-3 लॉग (NullLogger फ़ॉलबैक), PSR-14 इवेंट की द्वि-चैनल सूचना, ट्रांसपोर्ट परत की त्रुटियों का सामान्यीकरण

---

## दस्तावेज़ नेविगेशन

| दस्तावेज़ | लिंक |
|------|------|
| **परियोजना संरचना** | परियोजना संरचना (नीचे देखें) |
| **आर्किटेक्चर डिज़ाइन** | आर्किटेक्चर डिज़ाइन (नीचे देखें) · [architecture.svg](./images/architecture.svg) |
| **फ़ीचर डिज़ाइन** | फ़ीचर डिज़ाइन (नीचे देखें) · [features.svg](./images/features.svg) |
| **जीवनचक्र** | जीवनचक्र (नीचे देखें) · [lifecycle.svg](./images/lifecycle.svg) |
| **परियोजना का पालतू** | [Consu](./images/pet.svg) |
| **बहुभाषी README** | [docs/i18n/](../../../docs/i18n/) · [中文](../../../README.md) · [English](../en/README.md) · [日本語](../ja/README.md) · [한국어](../ko/README.md) · [Deutsch](../de/README.md) · [Français](../fr/README.md) · [Español](../es/README.md) · [Português](../pt/README.md) · [Русский](../ru/README.md) · [العربية](../ar/README.md) · [हिन्दी](../hi/README.md) · [বাংলা](../bn/README.md) · [Bahasa Indonesia](../id/README.md) |
| **दस्तावेज़ सूची** | [docs/README.md](../../README.md) |
| **Laravel एकीकरण** | नीचे देखें Laravel |
| **Hyperf एकीकरण** | नीचे देखें Hyperf |
| **webman एकीकरण** | नीचे देखें webman |
| **ThinkPHP एकीकरण** | नीचे देखें ThinkPHP |
| **Yii2 एकीकरण** | नीचे देखें [Yii2](#yii2) |
| **Yii3 एकीकरण** | नीचे देखें [Yii3](#yii3) |

---

## परियोजना संरचना

```
consul-php/
├── src/
│   ├── Client/                      # क्लाइंट एंट्री
│   │   ├── ConsulClient.php         # सिंक एंट्री: __get से API मॉड्यूल और उच्च-स्तरीय रैपर का वितरण
│   │   ├── ConsulAsyncClient.php    # Promise आधारित डेफ़र्ड-एक्ज़ीक्यूशन क्लाइंट
│   │   └── Promise.php              # हल्का Promise कार्यान्वयन
│   ├── Api/                         # Consul HTTP API v1 मॉड्यूल (18)
│   │   ├── Agent.php                # सदस्य, स्वयं की जानकारी, मेंटेनेंस मोड, join / leave
│   │   ├── Catalog.php              # सेवा और नोड कैटलॉग: रजिस्टर, डीरजिस्टर, क्वेरी
│   │   ├── Health.php               # health check: सेवा / नोड / स्थिति के अनुसार फ़िल्टर
│   │   ├── Kv.php                   # KV पढ़ना/लिखना, स्तर-वार सूची, रॉ बाइट्स, सत्र लॉक
│   │   ├── Session.php              # सत्र (डिस्ट्रिब्यूटेड लॉक का आधार): बनाना, रिन्यू, नष्ट करना
│   │   ├── Acl.php                  # Token / Policy / Role / AuthMethod
│   │   ├── Event.php                # उपयोगकर्ता इवेंट: fire / list
│   │   ├── Status.php               # क्लस्टर स्थिति: leader / peers
│   │   ├── Coordinate.php           # नेटवर्क निर्देशांक: datacenters / nodes
│   │   ├── Operator.php             # Raft / Autopilot / Keyring संचालन
│   │   ├── Snapshot.php             # स्नैपशॉट बैकअप और रिस्टोर (बाइनरी स्ट्रीम)
│   │   ├── Txn.php                  # लेन-देन: परमाणु रूप से कई key / बैच CAS
│   │   ├── ConfigEntry.php          # कॉन्फ़िगरेशन प्रविष्टि: mesh / gateway / service-intentions
│   │   ├── Connect.php              # service mesh प्राधिकरण श्रृंखला (intentions)
│   │   ├── Query.php                # तैयार क्वेरी: फ़ेलओवर / निकटतम खोज
│   │   ├── Peering.php              # क्लस्टर peering
│   │   ├── DiscoveryChain.php       # mesh discovery chain: रूटिंग / स्प्लिट / फ़ेलओवर रिज़ॉल्यूशन
│   │   ├── ExportedService.php      # पार्टिशन / peering के बीच सेवा निर्यात-आयात
│   ├── Service/                     # सेवा पंजीकरण और खोज
│   │   ├── Registry.php             # register / heartbeat / heartbeatFail / deregister
│   │   ├── Discovery.php            # healthyInstances / selectInstance / watch / stop
│   │   └── LoadBalancer/            # RoundRobin, Random, LoadBalancerInterface
│   ├── Config/                      # कॉन्फ़िगरेशन केंद्र
│   │   ├── ConfigCenter.php         # get / namespace / set / delete / watch
│   │   ├── Watcher.php              # हॉट अपडेट: लॉन्ग पोलिंग + डाउनग्रेड पोलिंग + स्वतः बहाली
│   │   └── ConfigChangedEvent.php   # PSR-14 कॉन्फ़िगरेशन परिवर्तन इवेंट
│   ├── Transport/                   # ट्रांसपोर्ट परत
│   │   ├── TransportInterface.php   # ट्रांसपोर्ट अनुबंध (getRaw / putRaw / getWithHeaders सहित)
│   │   └── Psr18Transport.php       # PSR-18 कार्यान्वयन: Token इंजेक्शन, डिकोडिंग, अपवाद मैपिंग
│   ├── Http/                        # अंतर्निहित PSR-7/17/18 (cURL क्लाइंट, Guzzle बिना फ़ॉलबैक)
│   ├── Support/                     # परियोजना के पालतू Consu का टर्मिनल संस्करण (Pet::art / Pet::say)
│   ├── Exception/                   # अपवाद प्रणाली (ConsulException और उसके उपवर्ग, 7)
│   └── Integration/                 # फ़्रेमवर्क अडैप्टर (अंतर्निहित, स्वतः खोज)
│       ├── ClientFactory.php        # PSR निर्भरताओं की स्वतः असेंबली
│       ├── Laravel/                 # ServiceProvider + Facade + config/consul.php
│       ├── Hyperf/                  # ConfigProvider + कोरूटीन क्लाइंट फ़ैक्टरी + config
│       ├── Webman/                  # प्लगइन इंस्टॉलेशन (Install) + config/app.php
│       ├── Thinkphp/                # ConsulService + config/consul.php
│       ├── Yii2/                    # Component + Bootstrap + config/consul.php
│       ├── Yii3/                    # config-plugin (di.php + params.php) + क्लाइंट फ़ैक्टरी
│       └── Native/                  # नेटिव PHP: पंजीकरण / heartbeat / स्वतः डीरजिस्टर एक पंक्ति में
├── tests/                           # PHPUnit केस (Api / Client / Config / Exception /
│                                    #   Integration / Service / Support / Transport)
├── docs/
│   ├── images/                      # पालतू और डिज़ाइन चित्र (SVG)
│   │   ├── pet.svg                  # परियोजना का पालतू Consu
│   │   ├── architecture.svg         # आर्किटेक्चर डिज़ाइन
│   │   ├── features.svg             # फ़ीचर डिज़ाइन
│   │   └── lifecycle.svg            # जीवनचक्र
│   ├── i18n/                        # en · ja · ko · de · fr · es · pt · ru · ar · hi · bn · id
│   └── reports/                     # कवरेज रिपोर्ट और टेस्ट रिपोर्ट
├── scripts/i18n-svg.php             # बहुभाषी संसाधन जनरेटर (extract / build / verify)
├── scripts/pet.php                  # composer pet एंट्री: टर्मिनल में पालतू को बुलाएँ
├── composer.json                    # निर्भरताएँ और फ़्रेमवर्क ऑटो-डिस्कवरी की घोषणाएँ
├── phpunit.xml.dist                 # टेस्ट कॉन्फ़िगरेशन
└── phpstan.neon                     # स्टैटिक विश्लेषण कॉन्फ़िगरेशन (level 5)
```

---

## फ़्रेमवर्क एकीकरण एक नज़र में

| | Laravel | Hyperf | webman | ThinkPHP | Yii2 | Yii3 |
|---|---|---|---|---|---|---|
| **एक्सटेंशन पैकेज** | अंतर्निहित | अंतर्निहित | अंतर्निहित | अंतर्निहित | अंतर्निहित | अंतर्निहित |
| **इंजेक्शन विधि** | स्वतः खोज + `ServiceProvider` | स्वतः खोज + `ConfigProvider` | मैन्युअल `new` / प्लगइन | कंटेनर में मैन्युअल `bind` | `bootstrap` में एक पंक्ति / `components` रजिस्ट्रेशन | `config-plugin` से `di` + `params` स्वतः मर्ज |
| **सुविधाजनक पहुँच** | `Consul` Facade | `#[Inject]` एनोटेशन | — | `app('consul')` हेल्पर | `Yii::$app->consul->client` | कंस्ट्रक्टर में `ConsulClient` इंजेक्शन (कंटेनर ऑटो-वायरिंग) |
| **कॉन्फ़िगरेशन स्थान** | `config/consul.php` | `config/autoload/consul.php` | `config/plugin/erikwang2013/consul-php/app.php` | `config/consul.php` | `config/web.php` का `components.consul` | `config/params.php` का `erikwang2013/consul-php` |
| **HTTP क्लाइंट** | Guzzle (PSR-18) | Swoole कोरूटीन क्लाइंट | Guzzle (PSR-18) | Guzzle (PSR-18) | Guzzle / अंतर्निहित cURL | कंटेनर का PSR-18 / अंतर्निहित cURL |
| **कैश** | Laravel Cache (PSR-16) | Hyperf Cache (PSR-16) | स्वयं इंजेक्ट करें | स्वयं इंजेक्ट करें | स्वयं इंजेक्ट करें (PSR-16) | कंटेनर का PSR-16 स्वतः इंजेक्ट |
| **हॉट अपडेट चलाना** | Artisan कमांड | `AbstractProcess` कोरूटीन | `Worker` प्रोसेस | Timer / Swoole प्रोसेस | स्थायी प्रोसेस / क्यू Worker | स्थायी प्रोसेस / क्यू Worker |
| **इवेंट श्रोता** | `EventServiceProvider` | Hyperf Event | — | ThinkPHP Listener | — | कंटेनर का PSR-14 स्वतः इंजेक्ट |
| **दस्तावेज़** | [सोर्स कोड](../../../src/Integration/Laravel/) | [सोर्स कोड](../../../src/Integration/Hyperf/) | [सोर्स कोड](../../../src/Integration/Webman/) | [सोर्स कोड](../../../src/Integration/Thinkphp/) | [सोर्स कोड](../../../src/Integration/Yii2/) | [सोर्स कोड](../../../src/Integration/Yii3/) |

### एक ही कार्य, अलग-अलग लिखने का तरीका

**क्लाइंट प्राप्त करना:**

| फ़्रेमवर्क | तरीका |
|------|------|
| सामान्य | `$client = new ConsulClient(['base_uri' => '...']);` |
| Laravel | `$client = app(ConsulClient::class);` या `Consul::kv->get(...)` |
| Hyperf | `#[Inject] private ConsulClient $consul;` |
| webman | `$client = new ConsulClient(['base_uri' => '...']);` |
| ThinkPHP | `$client = app('consul');` |
| Yii2 | `$client = Yii::$app->consul->client;` (कंट्रोलर में सीधे `ConsulClient` इंजेक्ट कर सकते हैं) |
| Yii3 | कंस्ट्रक्टर में `ConsulClient` इंजेक्शन (कंटेनर ऑटो-वायरिंग) |

**सेवा पंजीकरण:**

```php
// सभी फ़्रेमवर्क में एक ही API रहता है, अंतर केवल $client पाने के तरीके का है
$client->serviceRegistry()->register('my-app', '10.0.0.1', 8080, [
    'id'    => 'my-app-1',
    'tags'  => ['v1'],
    'check' => ['ttl' => '30s'],
]);
```

**कॉन्फ़िगरेशन पढ़ना:**

```php
// वही API; Laravel/Hyperf में कैश स्वतः उपयोग होता है
$dbHost = $client->configCenter()->get('app/db_host', 'default');
```

**हॉट अपडेट चलाने का तरीका:**

| फ़्रेमवर्क | प्रारंभ कमांड / तरीका | रनटाइम वातावरण |
|------|----------------|---------|
| Laravel | `php artisan consul:watch` | स्वतंत्र Artisan प्रोसेस |
| Hyperf | `ConsulWatchProcess` (स्वतः शुरू) | Swoole कोरूटीन |
| webman | `onWorkerStart` में fork करें | Worker प्रोसेस |
| ThinkPHP | Timer::setInterval / Swoole Process | स्वतंत्र प्रोसेस |
| Yii2 | स्थायी प्रोसेस / क्यू Worker में `configCenter()->watch()` | स्वतंत्र PHP प्रोसेस |
| Yii3 | स्थायी प्रोसेस / क्यू Worker में `configCenter()->watch()` | स्वतंत्र PHP प्रोसेस |

---

## इंस्टॉलेशन

```bash
# मुख्य पैकेज
composer require erikwang2013/consul-php

# PSR-18 कार्यान्वयन (वैकल्पिक: न इंस्टॉल करने पर अंतर्निहित cURL क्लाइंट इस्तेमाल होता है)
composer require guzzlehttp/guzzle php-http/guzzle7-adapter php-http/discovery
```

### फ़्रेमवर्क एकीकरण

फ़्रेमवर्क अडैप्टर मुख्य पैकेज में ही अंतर्निहित हैं, अलग से इंस्टॉल करने की ज़रूरत नहीं। मुख्य पैकेज इंस्टॉल करने के बाद संबंधित फ़्रेमवर्क उन्हें स्वतः खोजकर Consul सेवा रजिस्टर कर लेता है:

- **Laravel** — `ConsulServiceProvider` स्वतः खोजा जाता है, `Consul` Facade और डिपेंडेंसी इंजेक्शन उपलब्ध कराता है
- **Hyperf** — `ConfigProvider` स्वतः खोजा जाता है, कोरूटीन क्लाइंट फ़ैक्टरी और `#[Inject]` इंजेक्शन देता है
- **webman** — प्लगइन स्वतः खोजा जाता है, `composer install` के समय कॉन्फ़िगरेशन फ़ाइल स्वतः कॉपी हो जाती है
- **ThinkPHP** — `app/service` डायरेक्टरी में `ConsulService` बनाकर ऐप में रजिस्टर करें
- **Yii2** — ऐप कॉन्फ़िग के `bootstrap` array में `Bootstrap` क्लास की एक पंक्ति जोड़ें (Yii में composer ऑटो-डिस्कवरी नहीं होती; `bootstrap` Yii की ओर से एक्सटेंशन के लिए दिया गया आधिकारिक बूटस्ट्रैप तंत्र है)
- **Yii3** — इस पैकेज में `config-plugin` पहले से घोषित है, इसलिए इंस्टॉल के बाद `yiisoft/config` स्वतः `di` + `params` मर्ज कर देता है और कंस्ट्रक्टर इंजेक्शन से सीधे काम चल जाता है

---

## त्वरित शुरुआत (सामान्य)

```php
use Erikwang2013\Consul\Client\ConsulClient;

// बुनियादी उपयोग
$client = new ConsulClient(['base_uri' => 'http://127.0.0.1:8500']);

// ACL Token के साथ
$client = new ConsulClient([
    'base_uri' => 'http://127.0.0.1:8500',
    'token'    => 'your-consul-acl-token',
]);
```

Token `X-Consul-Token` request header के ज़रिए हर request में स्वतः जुड़ जाता है।

### सेवा पंजीकरण

TTL, HTTP, TCP, gRPC — चारों प्रकार के health check मोड समर्थित हैं।

```php
$registry = $client->serviceRegistry();

// TTL मोड — ऐप स्वयं heartbeat भेजता है
$registry->register('user-service', '192.168.1.10', 8080, [
    'id'    => 'user-service-1',
    'tags'  => ['v1', 'primary'],
    'meta'  => ['region' => 'cn-east'],
    'check' => [
        'ttl' => '30s',
        'deregister_critical_service_after' => '120s', // heartbeat टाइमआउट पर स्वतः डीरजिस्टर
    ],
]);

// HTTP मोड — Consul नियमित रूप से जाँच करता है
$registry->register('web', '192.168.1.10', 80, [
    'id'    => 'web-1',
    'check' => [
        'http'     => 'http://192.168.1.10:80/health',
        'interval' => '10s',
        'timeout'  => '3s',
    ],
]);

// TCP मोड
$registry->register('mysql', '192.168.1.10', 3306, [
    'check' => ['tcp' => '192.168.1.10:3306', 'interval' => '10s'],
]);

// gRPC मोड
$registry->register('grpc-svc', '192.168.1.10', 50051, [
    'check' => ['grpc' => '192.168.1.10:50051', 'interval' => '10s'],
]);

// heartbeat (TTL मोड)
$registry->heartbeat('user-service-1');

// डीरजिस्टर
$registry->deregister('user-service-1');
```

### सेवा खोज

RoundRobin (डिफ़ॉल्ट) और Random — दो लोड बैलेंसिंग नीतियाँ अंतर्निहित हैं।

```php
$discovery = $client->serviceDiscovery();

// सभी स्वस्थ इंस्टेंस
$instances = $discovery->healthyInstances('user-service');
// [
//   ['address' => '10.0.0.1', 'port' => 8080, 'service' => 'user-service', 'id' => 'user-1', 'tags' => ['v1']],
//   ['address' => '10.0.0.2', 'port' => 8080, 'service' => 'user-service', 'id' => 'user-2', 'tags' => ['v1']],
// ]

// लोड बैलेंसिंग से एक चुनें
$instance = $discovery->selectInstance('user-service');

// कस्टम लोड बैलेंसिंग नीति
use Erikwang2013\Consul\Service\LoadBalancer\Random;
$discovery = new Discovery($health, loadBalancer: new Random());

// सेवा इंस्टेंस में बदलाव की निगरानी
$discovery->watch('user-service', function (array $instances) {
    // इंस्टेंस के ऑनलाइन/ऑफ़लाइन होने पर कॉलबैक
});

// निगरानी बंद करना: केवल इसी इंस्टेंस का फ़्लैग बदलता है, इसलिए watch() के साथ एक ही प्रोसेस में होना ज़रूरी है (Swoole कोरूटीन स्मृति साझा करते हैं, यह संभव है)
// क्रॉस-प्रोसेस के लिए सिग्नल (pcntl_signal + posix_kill) या प्रोसेस मैनेजर इस्तेमाल करें; अंदर चल रहा request बाहर निकलने से पहले अधिकतम एक wait चक्र तक इंतज़ार कर सकता है
$discovery->stop();
```

### कॉन्फ़िगरेशन केंद्र

```php
$config = $client->configCenter();

// एकल key
$dbHost = $config->get('app/db_host', 'localhost');

// पूरा namespace
$all = $config->namespace('app/');
// ['app/db_host' => 'mysql.local', 'app/redis_host' => 'redis.local', ...]

// लिखें / हटाएँ
$config->set('app/cache_ttl', '3600');
$config->delete('app/old_key');

// हॉट अपडेट
$watcher = $config->watch('app/');
$watcher
    ->setBlockingWait(30)   // लॉन्ग पोलिंग टाइमआउट (सेकंड)
    ->setPollInterval(10)   // पोलिंग पर डाउनग्रेड का अंतराल (सेकंड)
    ->onChange(function (array $updated) {
        // कॉन्फ़िगरेशन बदलने पर कॉलबैक
    });
$watcher->start(); // ब्लॉकिंग, इसे अलग प्रोसेस/कोरूटीन में रखें
// $watcher->stop();  // केवल एक ही प्रोसेस (कोरूटीन सहित) में कॉल करने पर असर होता है; क्रॉस-प्रोसेस के लिए सिग्नल, विस्तार नीचे जीवनचक्र में
```

**हॉट अपडेट का सिद्धांत:** पहले Consul blocking query (`index` लॉन्ग पोलिंग) का उपयोग होता है; नेटवर्क त्रुटि पर स्वतः नियमित पोलिंग पर डाउनग्रेड हो जाता है, और कनेक्शन बहाल होने पर स्वतः लॉन्ग पोलिंग पर लौट आता है। कॉलबैक + PSR-14 EventDispatcher की द्वि-चैनल सूचना।

**कैश नीति:** PSR-16 कैश इंजेक्ट करने के बाद `get()` और `namespace()` स्वतः कैश पढ़ते/लिखते हैं। Watcher हमेशा Consul से रीयल-टाइम डेटा पढ़ता है, कैश का उपयोग नहीं करता।

### KV स्टोर

```php
$kv = $client->kv;

$kv->put('key', 'value');
$entry = $kv->get('key');              // key मौजूद न हो तो NotFoundException फेंकता है (Consul 404 लौटाता है); null केवल तब आता है जब रिस्पॉन्स खाली array हो
$all = $kv->all('prefix/');            // पुनरावर्ती सूची
$keys = $kv->keys('prefix/');          // केवल key के नाम
$keys = $kv->keys('prefix/', '/');     // विभाजक के अनुसार स्तर-वार सूची
$kv->delete('key');
```

### Health Check API

```php
$health = $client->health;

$health->service('user-service', ['passing' => true]);  // केवल स्वस्थ इंस्टेंस
$health->node('node-1');                                 // नोड की सभी जाँचें
$health->checks('user-service');                          // सेवा की सभी जाँचें
$health->state('critical');                               // स्थिति के अनुसार: passing/warning/critical
```

### Session / डिस्ट्रिब्यूटेड लॉक

```php
$session = $client->session;

$sess = $session->create([
    'Name'     => 'lock-session',
    'TTL'      => '30s',
    'Behavior' => 'delete',    // समय समाप्त होने पर संबंधित KV स्वतः हटाएँ
]);
$sessionId = $sess['ID'];

// संसाधन लॉक करें
$locked = $client->kv->put('lock/resource', '1', ['acquire' => $sessionId]);

// रिन्यू / रिलीज़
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

### असिंक क्लाइंट

```php
use Erikwang2013\Consul\Client\ConsulAsyncClient;

$client = new ConsulAsyncClient(['base_uri' => 'http://127.0.0.1:8500']);

$promise = $client->wrap(fn() => $client->kv->get('key'));

$promise
    ->then(fn($result) => print_r($result))
    ->catch(fn(\Throwable $e) => log_error($e));

$value = $promise->wait(); // ब्लॉक करके परिणाम प्राप्त करें
```

**ध्यान दें:** असिंक क्लाइंट Promise पैटर्न पर आधारित है और उन परिदृश्यों के लिए उपयुक्त है जहाँ समवर्ती request चाहिए। Hyperf के कोरूटीन वातावरण में डिफ़ॉल्ट HTTP क्लाइंट से ही कोरूटीन-स्तरीय समवर्तीता मिल जाती है।

---

## नेटिव PHP (बिना फ़्रेमवर्क, शून्य अतिरिक्त निर्भरताएँ)

जब फ़्रेमवर्क न हो और अलग से HTTP लाइब्रेरी भी इंस्टॉल न करनी हो, तो अंतर्निहित cURL क्लाइंट स्वतः फ़ॉलबैक हो जाता है और बिना किसी अतिरिक्त सेटअप के सीधे काम करता है:

```php
use Erikwang2013\Consul\Client\ConsulClient;
use Erikwang2013\Consul\Integration\Native\NativeService;

$client = new ConsulClient(['base_uri' => 'http://127.0.0.1:8500']);

// लंबे समय तक चलने वाली स्क्रिप्ट: एक ही पंक्ति में "रजिस्टर → TTL heartbeat → बाहर निकलते ही ऑटो डीरजिस्टर"
$service = NativeService::start($client->serviceRegistry(), 'my-app', '10.0.0.1', 8080, [
    'check' => ['ttl' => '30s', 'deregister_critical_service_after' => '120s'],
], heartbeatInterval: 10);

$service->serve();                       // heartbeat भेजते हुए ब्लॉक रहता है; pcntl इंस्टॉल हो तो Ctrl+C पहले डीरजिस्टर करता है
// लूप खुद चलाना चाहें तो यह भी कर सकते हैं: $service->heartbeat();  …  $service->stop();
```

HTTP क्लाइंट चुनने का क्रम: **मैन्युअल रूप से इंजेक्ट किया गया** > `php-http/discovery` से मिला कार्यान्वयन (Guzzle, Swoole कोरूटीन अडैप्टर आदि) > **अंतर्निहित cURL**।
अंतर्निहित कार्यान्वयन के पास अपने connect और कुल timeout होते हैं (डिफ़ॉल्ट 3s / 30s), और इसे इंजेक्ट करके बदला जा सकता है:

```php
use Erikwang2013\Consul\Http\CurlClient;

$client = new ConsulClient([...], new CurlClient(connectTimeout: 1.0, timeout: 5.0));
```

---

## विभिन्न फ़्रेमवर्क के लिए एकीकरण गाइड

### Laravel

Laravel `ConsulServiceProvider` को स्वतः खोज लेता है, मैन्युअल रजिस्ट्रेशन की ज़रूरत नहीं।

```bash
php artisan vendor:publish --tag=consul-config
```

`.env` में `CONSUL_BASE_URI` सेट करें, इसके बाद डिपेंडेंसी इंजेक्शन या Facade से उपयोग कर सकते हैं। Laravel एक्सटेंशन PSR-18 क्लाइंट, PSR-16 कैश, PSR-3 लॉग और PSR-14 इवेंट डिस्पैचर स्वतः इंजेक्ट कर देता है।

```php
// डिपेंडेंसी इंजेक्शन
use Erikwang2013\Consul\Client\ConsulClient;
public function show(ConsulClient $consul) { ... }

// Facade
use Consul;
$services = Consul::catalog->services();

// कॉन्फ़िगरेशन हॉट अपडेट — Artisan कमांड
// php artisan consul:watch
```

### Hyperf

Hyperf `ConfigProvider` को स्वतः खोज लेता है, मैन्युअल रजिस्ट्रेशन की ज़रूरत नहीं।

```bash
php bin/hyperf.php vendor:publish consul
```

Hyperf एक्सटेंशन `ConsulClient` को DI कंटेनर में स्वतः रजिस्टर कर देता है, और HTTP request डिफ़ॉल्ट रूप से Swoole कोरूटीन क्लाइंट का उपयोग करते हैं। सेवा पंजीकरण को `MainServerStart` इवेंट श्रोता में रखने की सलाह दी जाती है, और हॉट अपडेट के लिए `AbstractProcess` को कोरूटीन में चलाएँ।

```php
// एनोटेशन इंजेक्शन
#[Inject]
private ConsulClient $consul;

// सेवा पंजीकरण — MainServerStart इवेंट
$consul->serviceRegistry()->register(...);

// हॉट अपडेट — ConsulWatchProcess स्वतः शुरू होता है
```

### webman

webman प्लगइन को स्वतः खोज लेता है, और `composer install` के समय कॉन्फ़िगरेशन फ़ाइल स्वतः `config/plugin/erikwang2013/consul-php/` में कॉपी हो जाती है। चूँकि webman का आर्किटेक्चर मेमोरी में स्थायी रहने वाला है, सेवा पंजीकरण `onWorkerStart` कॉलबैक में रखें — पूरे सिस्टम में एक ही बार रजिस्टर करना काफ़ी है।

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

ThinkPHP में ऑटो-डिस्कवरी तंत्र नहीं है, Service को मैन्युअल रूप से रजिस्टर करना पड़ता है। कॉन्फ़िगरेशन फ़ाइल को `config/consul.php` में कॉपी करें, फिर `app/service` डायरेक्टरी में `ConsulService` रजिस्टर करें:

```php
// app/service/ConsulService.php
namespace app\service;

use Erikwang2013\Consul\Integration\Thinkphp\ConsulService as BaseConsulService;

class ConsulService extends BaseConsulService
{
}
```

या `app/AppService.php` में सीधे bind करें:

```php
$this->app->bind('consul', fn() => new ConsulClient(config('consul')));

// उपयोग
$services = app('consul')->catalog->services();

// हेल्पर फ़ंक्शन — app/common.php
function consul() { return app('consul'); }
```

- **सत्यापन**: साफ़ ThinkPHP 8.1 ऐप में परीक्षित — `ConsulService` को `app/service.php` में पंजीकृत करने पर `php think service:discover` सफलतापूर्वक पूरा होता है और `app('consul')` बाइंडिंग काम करती है; यह पैकेज ग्लोबल हेल्पर फ़ंक्शन परिभाषित नहीं करता, इसलिए ThinkPHP के `app()` / `env()` / `config()` से टकराव नहीं होता

### Yii2

Yii में composer ऑटो-डिस्कवरी तंत्र नहीं होता, इसलिए Yii की ओर से एक्सटेंशन के लिए दिए गए आधिकारिक बूटस्ट्रैप तंत्र से जोड़ें: ऐप कॉन्फ़िग के `bootstrap` array में एक पंक्ति जोड़ते ही `Yii::$app->consul` मिल जाता है (क्लाइंट लेज़ी-लोड होता है, केवल एक बार बनता है)।

```php
// config/web.php
'bootstrap' => [\Erikwang2013\Consul\Integration\Yii2\Bootstrap::class],

// कॉन्फ़िगरेशन बदलना हो तो कंपोनेंट सीधे रजिस्टर करें —— Bootstrap पहले से मौजूद consul कंपोनेंट को ओवरराइड नहीं करता
'components' => [
    'consul' => [
        'class'   => \Erikwang2013\Consul\Integration\Yii2\ConsulComponent::class,
        'baseUri' => getenv('CONSUL_BASE_URI') ?: 'http://127.0.0.1:8500',
        'token'   => getenv('CONSUL_TOKEN') ?: '',
    ],
],
```

Bootstrap का उपयोग न करना चाहें तो एकीकरण पैकेज का कॉन्फ़िग स्निपेट सीधे ऐप कॉन्फ़िग में मर्ज कर सकते हैं (`components` और `container` दोनों एक साथ दें, ताकि कंटेनर का `ConsulClient` भी उसी स्रोत से बने):

```php
$config = ArrayHelper::merge($config, require __DIR__ . '/../vendor/erikwang2013/consul-php/src/Integration/Yii2/config/consul.php');
```

उपयोग अन्य फ़्रेमवर्क जैसा ही है, और कंट्रोलर में सीधे इंजेक्ट भी किया जा सकता है:

```php
$client = Yii::$app->consul->client;
$client->serviceRegistry()->register('yii-app', '10.0.0.1', 8080, ['check' => ['ttl' => '30s']]);

public function actionIndex(\Erikwang2013\Consul\Client\ConsulClient $consul) { ... }
```

- **कॉन्फ़िगरेशन विकल्प**: `baseUri` / `token` / `cache` (स्विच और TTL) / `options` (timeout, retry आदि; एक ही नाम की key हो तो `options` ही मान्य होगा); क्लाइंट का पूरा नियंत्रण लेना हो तो `Yii::$app->consul->client = $client` (यानी `setClient()`)
- **कैश**: PSR-16 कार्यान्वयन (`psrCache`) स्वयं इंजेक्ट करना होगा। Yii का अंतर्निहित `cache` कंपोनेंट PSR-16 नहीं है —— कैश मिस पर वह डिफ़ॉल्ट मान के बजाय `false` लौटाता है, इसलिए सीधे देने पर "मिस" को "हिट" मान लिया जाएगा
- **सेवा पंजीकरण**: इसे web request में न रखें (हर request पर दोबारा रजिस्टर हो जाएगा), बल्कि कस्टम console कमांड या स्थायी प्रोसेस में रखें; स्थायी प्रोसेस में [NativeService](../../../src/Integration/Native/NativeService.php) से एक ही पंक्ति में "रजिस्टर → TTL heartbeat → बाहर निकलते ही ऑटो डीरजिस्टर" मिल जाता है

### Yii3

Yii3 पूरी तरह PSR पर चलता है (PSR-11 कंटेनर + `yiisoft/config` कॉन्फ़िगरेशन प्लगइन)। इस पैकेज में `config-plugin` पहले से घोषित है, इसलिए इंस्टॉल करते ही `di.php` और `params.php` स्वतः ऐप कॉन्फ़िग में मर्ज हो जाते हैं — मैन्युअल रजिस्ट्रेशन की ज़रूरत नहीं:

```bash
composer require erikwang2013/consul-php
```

```php
// कंस्ट्रक्टर इंजेक्शन ही काफ़ी है —— कंटेनर का PSR-18/17 HTTP क्लाइंट, PSR-3 लॉग, PSR-16 कैश और
// PSR-14 इवेंट डिस्पैचर स्वतः इंजेक्ट हो जाते हैं; जो बाइंड न हों वहाँ लाइब्रेरी का डिफ़ॉल्ट चलता है (discovery → अंतर्निहित cURL, NullLogger)
final class ServiceController
{
    public function __construct(private ConsulClient $consul) {}

    public function register(): void
    {
        $this->consul->serviceRegistry()->register('yii3-app', '10.0.0.1', 8080, ['check' => ['ttl' => '30s']]);
    }
}
```

कॉन्फ़िगरेशन ऐप के अपने `config/params.php` में लिखें (शीर्ष-स्तरीय key इस पैकेज का नाम है, जैसा अन्य Yii3 पैकेजों में होता है), जो इस पैकेज के डिफ़ॉल्ट मानों को पुनरावर्ती रूप से ओवरराइड करता है:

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

- **कैश**: Yii3 का `yiisoft/cache` खुद PSR-16 है, इसलिए `Psr\SimpleCache\CacheInterface` बाइंड होते ही कैश स्वतः काम करता है (Yii2 का cache कंपोनेंट PSR-16 नहीं है, दोनों का व्यवहार अलग है)
- **ग़लत टाइप बाइंड होने पर सीधे त्रुटि**: कंटेनर में `Psr\SimpleCache\CacheInterface` जैसा कार्यान्वयन इंटरफ़ेस पूरा न करे तो `RuntimeException` फेंका जाता है, त्रुटि ट्रांसपोर्ट परत तक टाली नहीं जाती
- **कार्यान्वयन बदलना**: क्लाइंट का पूरा नियंत्रण लेना हो (मल्टी-क्लस्टर, कस्टम HTTP क्लाइंट), तो ऐप के `config/di.php` में `ConsulClient::class` फिर से परिभाषित करके इस पैकेज की परिभाषा ओवरराइड कर सकते हैं

---

## कस्टम HTTP क्लाइंट

```php
$client = new ConsulClient(
    config:          ['base_uri' => 'http://consul:8500', 'token' => 'acl-token'],
    httpClient:      $myPsr18Client,        // अनिवार्य या स्वतः खोजा जाए
    requestFactory:  $myRequestFactory,      // ऊपर जैसा ही
    streamFactory:   $myStreamFactory,       // ऊपर जैसा ही
    logger:          $myLogger,              // PSR-3, वैकल्पिक
    cache:           $myCache,               // PSR-16, वैकल्पिक
    eventDispatcher: $myEventDispatcher,     // PSR-14, वैकल्पिक
);
```

`config` में समर्थित key:

| key | डिफ़ॉल्ट | विवरण |
|---|---|---|
| `base_uri` | `http://127.0.0.1:8500` | scheme न हो तो `http://` स्वतः जुड़ जाता है (`127.0.0.1:8500` जैसा environment variable से लिया गया रूप सीधे काम करता है); केवल `http://` और `https://` स्वीकार्य हैं |
| `token` | — | ACL Token, `X-Consul-Token` के रूप में इंजेक्ट होता है |
| `cache.enable` / `cache.ttl` | `false` / कोई नहीं | इंजेक्ट किए गए PSR-16 कैश के साथ मिलकर `Discovery::healthyInstances()` और `ConfigCenter::get()` पर लागू होता है (`cache.enable` केवल फ़्रेमवर्क अडैप्टर पढ़ते हैं; मैनुअल निर्माण में कैश इंजेक्ट करना ही पर्याप्त है) |
| `timeout.connect` / `timeout.total` | `3.0` / `0` (कोई सीमा नहीं) | केवल अंतर्निहित cURL क्लाइंट पर लागू। **`total` को `blockingWait` से छोटा न रखें**, वरना लॉन्ग पोलिंग ज़रूर टाइमआउट मानी जाएगी और डाउनग्रेड हो जाएगी |
| `retry.times` / `retry.delay_ms` | `0` / `50` | ट्रांसपोर्ट विफलता पर रिट्राई की संख्या और पहला बैकऑफ़ (घातांकीय वृद्धि); केवल idempotent मेथड (GET/PUT/DELETE) पर लागू |

---

## API मॉड्यूल त्वरित संदर्भ

| प्रॉपर्टी | क्लास | मुख्य मेथड |
|------|-----|---------|
| `$client->kv` | `Api\Kv` | `get` `put` `delete` `all` `keys` (`put`/`delete` में `cas` `flags` `acquire` `release` समर्थित) |
| `$client->agent` | `Api\Agent` | `members` `self` `registerService` `deregisterService` `checks` `services` `service` `healthServiceByName` `healthServiceById` `checkRegister` `checkUpdate` `checkDeregister` `checkPass/Fail/Warn` `maintenance` `join` `forceLeave` `leave` `reload` `host` `version` `metrics` `connectAuthorize` `connectCaRoots` `connectCaLeaf` `updateToken` |
| `$client->catalog` | `Api\Catalog` | `register` `deregister` `nodes` `services` `service` `node` `nodeServices` `connect` `datacenters` `gatewayServices` |
| `$client->health` | `Api\Health` | `service` `node` `checks` `state` `connect` `ingress` (`node_meta` के बहु-मान, `stale`/`consistent`/`max_stale` समर्थित) |
| `$client->session` | `Api\Session` | `create` `destroy` `renew` `info` `all` `node` |
| `$client->acl` | `Api\Acl` | `token*` `policy*` `role*` `authMethod*` `bindingRule*` `login` `logout` `bootstrap` `replication` |
| `$client->event` | `Api\Event` | `fire` `list` (`index`/`wait` ब्लॉकिंग क्वेरी समर्थित) |
| `$client->status` | `Api\Status` | `leader` `peers` |
| `$client->coordinate` | `Api\Coordinate` | `datacenters` `nodes` `node` `update` |
| `$client->operator` | `Api\Operator` | `raftConfig` `raftPeer` `raftTransferLeader` `autopilotConfig` `autopilotHealth` `autopilotState` `features` `feature` `keyring` (कॉन्स्टेंट: `KEYRING_LIST` `KEYRING_INSTALL` `KEYRING_USE` `KEYRING_REMOVE`) |
| `$client->snapshot` | `Api\Snapshot` | `save` (`getRaw()` से रॉ स्नैपशॉट बाइट्स लौटाता है) `restore` (`putRaw()` से रॉ बाइट्स भेजता है) |
| `$client->txn` | `Api\Txn` | `apply` + `set` `cas` `lock` `unlock` `get` `getTree` `delete` `deleteTree` `deleteCas` `checkIndex` `checkSession` `checkNotExists` `raw` (परमाणु रूप से कई key वाला लेन-देन) |
| `$client->configEntry` | `Api\ConfigEntry` | `set` `get` `list` `delete` (`service-defaults` / `proxy-defaults` / `mesh` / gateway / `service-intentions` / `exported-services`) |
| `$client->connect` | `Api\Connect` | `intentions` `intentionCreate` `intentionRead` `intentionUpdate` `intentionDelete` `intentionMatch` `intentionCheck` (service mesh प्राधिकरण श्रृंखला) |
| `$client->query` | `Api\Query` | `list` `create` `read` `update` `delete` `execute` `explain` (तैयार क्वेरी: फ़ेलओवर / निकटतम खोज) |
| `$client->peering` | `Api\Peering` | `generateToken` `establish` `list` `read` `delete` (क्लस्टर peering) |
| `$client->discoveryChain` | `Api\DiscoveryChain` | `read` (mesh discovery chain: रूटिंग / विभाजन / फ़ेलओवर का हल किया गया परिणाम, `compile-dc` और ब्लॉकिंग क्वेरी समर्थित) |
| `$client->exportedService` | `Api\ExportedService` | `exported` `imported` (क्रॉस-पार्टीशन / peering में निर्यात और आयात की गई सेवाएँ) |

**दो एंडपॉइंट समर्थित नहीं हैं**: `/v1/agent/metrics/stream` और `/v1/agent/monitor` लंबे कनेक्शन वाले स्ट्रीमिंग इंटरफ़ेस हैं (पहला मेट्रिक्स, दूसरा रीयल-टाइम लॉग भेजता है); इस लाइब्रेरी की ट्रांसपोर्ट परत request-response मॉडल पर आधारित है, इसलिए इन्हें जोड़ने पर केवल हमेशा के लिए ब्लॉक रहने वाला कॉल मिलेगा — इसीलिए ये **जानबूझकर उपलब्ध नहीं कराए गए हैं**। स्ट्रीमिंग की ज़रूरत हो तो सीधे Agent पर request भेजें। `Agent::metrics(['format' => 'prometheus'])` `['format' => 'prometheus', 'body' => <रॉ टेक्स्ट>]` लौटाता है, क्योंकि Prometheus फ़ॉर्मैट JSON नहीं है।

उच्च-स्तरीय रैपर:

| मेथड | रिटर्न | विवरण |
|------|------|------|
| `$client->serviceRegistry()` | `Service\Registry` | सेवा पंजीकरण/heartbeat/डीरजिस्टर |
| `$client->serviceDiscovery()` | `Service\Discovery` | इंस्टेंस सूची/लोड बैलेंसिंग/परिवर्तन निगरानी |
| `$client->configCenter()` | `Config\ConfigCenter` | कॉन्फ़िगरेशन पढ़ना-लिखना/कैश/हॉट अपडेट |

---

## अपवाद प्रणाली

सभी अपवाद `ConsulException` से विरासत में आते हैं (जो `RuntimeException` से विरासत में आता है):

```
ConsulException
├── ClientException           HTTP ट्रांसपोर्ट त्रुटि (कनेक्शन विफल, DNS, टाइमआउट आदि)
├── ServerException           Consul ने 5xx लौटाया
└── ConsulRequestException    Consul ने 4xx लौटाया
    ├── NotFoundException     404
    └── AccessDeniedException 403
```

```php
try {
    $client->kv->get('key');
} catch (ClientException $e) {
    // नेटवर्क समस्या
} catch (NotFoundException $e) {
    // संसाधन मौजूद नहीं है
} catch (ConsulException $e) {
    // अन्य Consul त्रुटि
}
```

---

## आर्किटेक्चर डिज़ाइन

![consul-php आर्किटेक्चर डिज़ाइन](./images/architecture.svg)

निर्भरता की दिशा ऊपर से नीचे है, हर परत केवल नीचे की परत के एब्स्ट्रैक्शन पर निर्भर करती है:

- **अनुप्रयोग परत / एकीकरण परत** —— 6 फ़्रेमवर्क अडैप्टर मुख्य पैकेज की `src/Integration/` में अंतर्निहित हैं और composer द्वारा स्वतः खोजे-रजिस्टर होते हैं; अनुप्रयोग परत को हमेशा केवल एक ही एंट्री `ConsulClient` दिखती है।
- **क्लाइंट** —— `ConsulClient` `__get` के ज़रिए 18 API मॉड्यूल (`$client->kv`, `$client->health` …) और 3 उच्च-स्तरीय रैपर (`serviceRegistry()` / `serviceDiscovery()` / `configCenter()`) एक समान रूप से उजागर करता है; `ConsulAsyncClient` Promise आधारित डेफ़र्ड-एक्ज़ीक्यूशन देता है।
- **उच्च-स्तरीय रैपर** —— `Registry` / `Discovery` / `ConfigCenter` API मॉड्यूल को संयोजित करते हैं; `Watcher` लॉन्ग पोलिंग के लिए `getWithHeaders()` से मिले `X-Consul-Index` पर निर्भर करता है।
- **API मॉड्यूल** —— एक मॉड्यूल Consul v1 के एक एंडपॉइंट समूह से मेल खाता है, और सब एक ही `TransportInterface` से होकर आते-जाते हैं।
- **ट्रांसपोर्ट परत** —— `Psr18Transport` Token इंजेक्शन, स्टेटस कोड जाँच, JSON डिकोडिंग और अपवाद मैपिंग संभालता है, और पूरे पैकेज का एकमात्र नेटवर्क निकास बिंदु है।
- **PSR एब्स्ट्रैक्शन** —— केवल PSR इंटरफ़ेस (18/17/16/14/3) पर निर्भर; HTTP क्लाइंट, कैश, लॉग और इवेंट डिस्पैचर सभी बदले जा सकते हैं, और इंजेक्ट न होने पर स्वतः फ़ॉलबैक हो जाता है।

---

## फ़ीचर डिज़ाइन

![consul-php फ़ीचर डिज़ाइन](./images/features.svg)

क्षमता मानचित्र: सेवा पंजीकरण-खोज, कॉन्फ़िगरेशन केंद्र और हॉट अपडेट, KV / health check / सत्र लॉक / ACL / क्लस्टर संचालन, 6 फ़्रेमवर्क अडैप्टर और विश्वसनीयता डिज़ाइन। हर क्षमता कार्ड पर संबंधित एंट्री क्लास अंकित है; कॉल करने का विस्तृत तरीका ऊपर "त्वरित शुरुआत (सामान्य)" और "API मॉड्यूल त्वरित संदर्भ" में देखें।

---

## जीवनचक्र

![consul-php जीवनचक्र](./images/lifecycle.svg)

- **सेवा इंस्टेंस का जीवनचक्र** —— `register()` → passing (`heartbeat()` समय-समय पर रिन्यू करता है) → warning → critical → स्वतः या सक्रिय रूप से डीरजिस्टर; heartbeat बहाल होने पर critical से वापस passing में आ सकते हैं, दोबारा रजिस्टर करने की ज़रूरत नहीं।
- **कॉन्फ़िगरेशन हॉट अपडेट का जीवनचक्र** —— `watch()` blocking query शुरू करता है (डिफ़ॉल्ट 30s, `X-Consul-Index` के साथ) → परिवर्तन का पता लगाना → `onChange` कॉलबैक + `ConfigChangedEvent`; ब्लॉकिंग विफल होने पर स्वतः नियमित पोलिंग पर डाउनग्रेड (डिफ़ॉल्ट 10s), और **लगातार 5 सफलताओं के बाद** फिर लॉन्ग पोलिंग पर वापस (बीच में कोई भी पोलिंग विफल हो तो काउंटर शून्य हो जाता है)।
  दोनों setter की न्यूनतम सीमा 1 सेकंड है (`setBlockingWait` / `setPollInterval`, अमान्य मान पर `InvalidArgumentException`) —— अंतराल 0 होने पर बिना बैकऑफ़ busy-wait होगा, और `wait` ग़ैर-धनात्मक होने पर Consul अपनी डिफ़ॉल्ट 5 मिनट की होल्ड पर लौट जाता है।
  `stop()` **इसी इंस्टेंस** का फ़्लैग बदलता है: एक ही प्रोसेस (Swoole कोरूटीन सहित) में असर करता है, क्रॉस-प्रोसेस के लिए सिग्नल (`pcntl_signal` + `posix_kill`) या प्रोसेस मैनेजर चाहिए; अंदर चल रहा request बाहर निकलने से पहले अधिकतम एक wait चक्र तक इंतज़ार कर सकता है।
- **एकल request का जीवनचक्र** —— API मॉड्यूल → `Psr18Transport` PSR-17 request बनाता है → `X-Consul-Token` इंजेक्ट → PSR-18 से भेजना → स्टेटस कोड जाँच → JSON डिकोडिंग (`getRaw()` सीधे रॉ बाइट्स लौटाता है) → array रिटर्न; 401/403/404/5xx और ट्रांसपोर्ट विफलता क्रमशः संबंधित अपवाद में मैप होते हैं।

---

## परियोजना का पालतू Consu

पालतू केवल एक चित्र नहीं है, टर्मिनल और कोड दोनों से बुलाया जा सकता है:

```bash
composer pet
```

```text
╭───────────────────────────────────────────────────────────────────────────╮
│ consul-php · PHP Consul क्लाइंट — एक composer require, छहों फ़्रेमवर्क में heartbeat │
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

कोड में सीधे `Erikwang2013\Consul\Support\Pet` कॉल करें:

```php
use Erikwang2013\Consul\Support\Pet;

echo Pet::art();                      // केवल पालतू
echo Pet::say('consul कॉन्फ़िगरेशन तैयार है');    // सिर के ऊपर बबल + पालतू
echo Pet::art(false);                 // ज़बरदस्ती सादा टेक्स्ट
```

रंग टर्मिनल की क्षमता के अनुसार स्वतः तय होते हैं: non-TTY या `NO_COLOR` सेट होने पर सादा टेक्स्ट आउटपुट होता है, जिससे लॉग और CI आउटपुट दूषित नहीं होते।

सेटिंग [pet.svg](./images/pet.svg) के अनुरूप है: एंटेना = health check का heartbeat (passing हरा), चश्मा = सेवा खोज, छाती की स्पंदन-रेखा = सेवा की स्थिति (Consul मैजेंटा), कमर का बैज = ACL Token।

---

## न्यूनतम आवश्यकताएँ

- PHP 8.0+ (CI 8.0 – 8.6 कवर करता है; PHP 8.5 / 8.6 पर परीक्षित)
- Composer
- PSR-18 HTTP Client का कार्यान्वयन — कुछ भी इंजेक्ट या इंस्टॉल न होने पर स्वतः अंतर्निहित cURL क्लाइंट पर फ़ॉलबैक (curl एक्सटेंशन आवश्यक)
- [वैकल्पिक] PSR-16 कैश — `Discovery::healthyInstances()` / `ConfigCenter::get()` स्वतः कैश करते हैं
- [वैकल्पिक] PSR-3 Logger — request लॉग
- [वैकल्पिक] PSR-14 EventDispatcher — `ConfigChangedEvent` इवेंट

## ओपन सोर्स आसान नहीं है, आपका समर्थन स्वागत है

| WeChat | Alipay |
|:---:|:---:|
| <img src="../../weixinpay.png" width="130" height="130" alt="WeChat Pay" title="WeChat Pay"> | <img src="../../alipay.png" width="130" height="130" alt="Alipay" title="Alipay"> |

---

## License

MIT

यह अनुवाद AI द्वारा तैयार किया गया है; यदि कहीं अशुद्धि मिले तो Issue/PR का स्वागत है।
