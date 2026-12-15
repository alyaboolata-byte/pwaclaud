<?php
declare(strict_types=1);

const HOST = 'dragonmoney-vhod.online';
const INDEXNOW_KEY = '9d4c782f321e4a77b687640c691a0128';
const YANDEX_VERIFICATION = 'PENDING';
const METRIKA_ID = 0;
const OFFER_URL = 'https://r1wqqtz.com/?open=register&p=v9fa&sub_id1=dragonmoney-vhod.online&sub_id2=main';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /go/\nHost: " . HOST . "\nSitemap: https://" . HOST . "/sitemap.xml\n";
    exit;
}
if ($path === '/sitemap.xml') {
    $lastmod = gmdate('Y-m-d', filemtime(__FILE__));
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>https://' . HOST . '/</loc><lastmod>' . $lastmod . '</lastmod><priority>1.0</priority></url></urlset>';
    exit;
}
if ($path === '/' . INDEXNOW_KEY . '.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo INDEXNOW_KEY;
    exit;
}
if ($path === '/favicon.svg') {
    header('Content-Type: image/svg+xml; charset=utf-8');
    echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="16" fill="#161024"/><path d="M17 15h18c10 0 16 6 16 17s-6 17-16 17H17z" fill="#ffcc66"/><path d="M27 24h7c4 0 7 3 7 8s-3 8-7 8h-7z" fill="#161024"/></svg>';
    exit;
}
if ($path === '/go/main') {
    header('Location: ' . OFFER_URL, true, 302);
    exit;
}
if ($path !== '/') {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="ru"><meta name="robots" content="noindex,follow"><title>404</title><h1>Страница не найдена</h1><p><a href="/">Вернуться к инструкции по входу</a></p></html>';
    exit;
}

$modified = gmdate('c', filemtime(__FILE__));
$faq = [
    ['Почему не открывается форма входа Dragon Money?', 'Сначала проверь соединение и итоговый адрес в строке браузера. Затем открой страницу в приватном окне без старого кеша. Если проблема повторяется на нескольких сетях, не вводи данные на случайных копиях страницы и используй только ранее подтверждённый канал доступа.'],
    ['Что делать, если пароль перестал подходить?', 'Не перебирай пароль много раз. Запусти восстановление через тот контакт, который был привязан к существующему профилю. Перед отправкой формы проверь домен, а полученный одноразовый код никому не сообщай.'],
    ['Почему код подтверждения не приходит?', 'Проверь выбранный канал, формат номера или адрес почты, папку со спамом и системное время устройства. Не запрашивай десятки кодов подряд: дождись окончания таймера и используй только последнее сообщение.'],
    ['Можно ли войти с нового телефона?', 'Да, если у тебя сохранился доступ к привязанному телефону или почте. После входа проверь активные сессии и заверши незнакомые подключения. Создавать новый аккаунт только из-за смены устройства не нужно.'],
    ['Чем вход в браузере отличается от приложения?', 'Данные аккаунта должны быть одинаковыми. Браузер не требует установки, а приложение может работать быстрее и присылать уведомления. Устанавливать файл следует только после проверки источника, версии и издателя.'],
    ['Что делать, если после входа отображается пустой профиль?', 'Сверь способ авторизации с тем, который использовался при регистрации. Вход по телефону, почте или через другой канал может открыть другой профиль. Не совершай операций, пока не проверишь идентификатор аккаунта и историю.'],
];
$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn(array $item): array => [
        '@type' => 'Question',
        'name' => $item[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
    ], $faq),
];
$pageSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Dragon Money вход — личный кабинет и восстановление доступа',
    'url' => 'https://' . HOST . '/',
    'dateModified' => $modified,
    'inLanguage' => 'ru-RU',
    'isPartOf' => ['@type' => 'WebSite', 'name' => 'Dragon Money: справочник по входу', 'url' => 'https://' . HOST . '/'],
];
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dragon Money вход — личный кабинет и восстановление доступа</title>
  <meta name="description" content="Dragon Money вход в личный кабинет: проверка адреса, авторизация по телефону или почте, восстановление пароля, новый телефон и решение ошибок.">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <meta name="yandex-verification" content="<?= htmlspecialchars(YANDEX_VERIFICATION, ENT_QUOTES) ?>">
  <link rel="canonical" href="https://<?= HOST ?>/">
  <link rel="alternate" hreflang="ru" href="https://<?= HOST ?>/">
  <meta property="og:type" content="article">
  <meta property="og:url" content="https://<?= HOST ?>/">
  <meta property="og:title" content="Dragon Money вход — личный кабинет и восстановление доступа">
  <meta property="og:description" content="Пошаговая инструкция по входу, восстановлению доступа и проверке безопасности аккаунта Dragon Money.">
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <script type="application/ld+json"><?= json_encode($pageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <?php if (METRIKA_ID > 0): ?><script>(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();for(var j=0;j<document.scripts.length;j++){if(document.scripts[j].src===r){return}}k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,'script','https://mc.yandex.ru/metrika/tag.js','ym');ym(<?= METRIKA_ID ?>,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:true});</script><?php endif; ?>
  <style>
    :root{--bg:#0e0b15;--card:#181323;--card2:#21182f;--text:#f7f3ff;--muted:#b9afc9;--gold:#ffcc66;--violet:#9a78ff;--line:#382c4b;--green:#73e0b2}*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:radial-gradient(circle at 75% 0,#2b1844 0,transparent 36%),var(--bg);color:var(--text);font:17px/1.68 system-ui,-apple-system,Segoe UI,sans-serif}.wrap{width:min(1120px,calc(100% - 32px));margin:auto}header{position:sticky;top:0;z-index:5;background:rgba(14,11,21,.9);backdrop-filter:blur(16px);border-bottom:1px solid var(--line)}nav{display:flex;align-items:center;gap:24px;min-height:72px}.logo{color:var(--text);font-weight:850;text-decoration:none;letter-spacing:.02em}.logo b{display:inline-grid;place-items:center;width:34px;height:34px;margin-right:10px;border-radius:10px;background:var(--gold);color:#171020}.navlinks{display:flex;gap:18px;margin-left:auto;overflow:auto}.navlinks a{color:var(--muted);text-decoration:none;white-space:nowrap}.navlinks a:hover{color:var(--gold)}.hero{padding:80px 0 54px}.grid{display:grid;grid-template-columns:1.35fr .65fr;gap:28px;align-items:stretch}.eyebrow{color:var(--gold);font-weight:800;text-transform:uppercase;letter-spacing:.12em;font-size:13px}h1{font-size:clamp(39px,6vw,72px);line-height:1.02;margin:.18em 0 .35em;max-width:15ch}h2{font-size:clamp(28px,4vw,42px);line-height:1.15;margin:0 0 18px}h3{font-size:21px;line-height:1.3;margin:0 0 9px}.lead{font-size:21px;color:#ddd4e9;max-width:750px}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}.btn{display:inline-block;padding:14px 21px;border-radius:12px;background:var(--gold);color:#1b1322;text-decoration:none;font-weight:850}.btn.alt{background:transparent;color:var(--text);border:1px solid var(--line)}.summary,.section,.step,.faq details{background:linear-gradient(145deg,var(--card2),var(--card));border:1px solid var(--line);border-radius:20px}.summary{padding:28px}.summary ul{padding-left:20px}.summary li{margin:10px 0}.ok{color:var(--green)}main>section{padding:36px 0;scroll-margin-top:92px}.section{padding:clamp(24px,4vw,48px)}.section p{color:#d6cde2}.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:26px}.step{padding:22px}.step span{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#302240;color:var(--gold);font-weight:900;margin-bottom:14px}.toc{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}.toc a,.related a{color:#d7c8ff;text-decoration:none;border:1px solid var(--line);border-radius:999px;padding:8px 13px}.warning{border-left:4px solid var(--gold);padding:16px 20px;background:#1a1424;border-radius:0 14px 14px 0}.checklist{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}.checklist div{padding:18px;background:#15101e;border:1px solid var(--line);border-radius:14px}.faq{display:grid;gap:12px}.faq details{padding:18px 22px}.faq summary{font-weight:800;cursor:pointer}.related{display:flex;gap:10px;flex-wrap:wrap}footer{margin-top:42px;padding:34px 0;border-top:1px solid var(--line);color:var(--muted)}@media(max-width:820px){.grid,.steps,.checklist{grid-template-columns:1fr}.navlinks{display:none}.hero{padding-top:48px}h1{font-size:43px}.summary{margin-top:4px}}
  </style>
</head>
<body>
<header><nav class="wrap"><a class="logo" href="/"><b>D</b>DRAGON MONEY</a><div class="navlinks"><a href="#login">Вход</a><a href="#restore">Восстановление</a><a href="#errors">Ошибки</a><a href="#security">Безопасность</a><a href="#faq">FAQ</a></div></nav></header>
<main>
  <section class="hero"><div class="wrap grid"><div><div class="eyebrow">Пошаговая инструкция · 18+</div><h1>Dragon Money: вход в личный кабинет</h1><p class="lead">Разбираем весь путь от проверки адреса до восстановления доступа. Инструкция подходит, если форма не открывается, пароль не принимается, код не приходит или после смены телефона отображается другой профиль.</p><div class="actions"><a class="btn" href="#login">Перейти к инструкции</a><a class="btn alt" href="/go/main" rel="nofollow sponsored">Открыть партнёрскую страницу ↗</a></div><div class="toc"><a href="#address">Проверить адрес</a><a href="#methods">Выбрать способ входа</a><a href="#new-device">Новый телефон</a><a href="#mobile">Мобильный вход</a></div></div><aside class="summary"><h2>Перед авторизацией</h2><ul><li><span class="ok">✓</span> Сверь итоговый домен в адресной строке.</li><li><span class="ok">✓</span> Используй контакт существующего аккаунта.</li><li><span class="ok">✓</span> Не передавай одноразовый код третьим лицам.</li><li><span class="ok">✓</span> Не создавай дубль профиля при проблеме со входом.</li></ul></aside></div></section>

  <section id="login"><div class="wrap section"><h2>Как выполнить вход в Dragon Money</h2><p>Начинай не с ввода пароля, а с проверки страницы. Одинаковый логотип и похожее название не подтверждают, что форма относится к нужному сервису. Посмотри на адрес целиком, наличие защищённого соединения и конечный домен после всех переходов. Если браузер показывает предупреждение о сертификате, неожиданную загрузку файла или перенаправление на посторонний адрес, закрой вкладку.</p><p>После проверки выбери тот же способ авторизации, который использовался при создании профиля. Номер телефона и электронная почта могут вести к разным учётным записям. Если раньше вход выполнялся по номеру, не переключайся на почту только потому, что она доступна. Сначала восстанови исходный канал, иначе можно случайно открыть новый пустой профиль.</p><div class="steps"><article class="step"><span>1</span><h3>Открой проверенный адрес</h3><p>Используй собственную закладку или ранее подтверждённый канал. После перехода ещё раз прочитай домен.</p></article><article class="step"><span>2</span><h3>Укажи привычный логин</h3><p>Выбери телефон, почту или другой способ, который был привязан при регистрации.</p></article><article class="step"><span>3</span><h3>Проверь профиль</h3><p>После входа сверь идентификатор, валюту, историю и активные сессии до любых операций.</p></article></div></div></section>

  <section id="address"><div class="wrap section"><h2>Как проверить адрес перед входом</h2><p>Главный ориентир — не рекламный заголовок, а конечный URL. Ссылки из мессенджеров, комментариев и рекламных объявлений могут сначала открывать промежуточный домен. Дождись окончания перехода и только затем оценивай страницу. В адресе не должно быть подмены букв похожими символами, лишнего поддомена после названия бренда или непонятных параметров, требующих повторной авторизации.</p><div class="checklist"><div><h3>Соединение</h3><p>Страница должна открываться по HTTPS без предупреждений браузера. Сам значок замка не доказывает владельца, но ошибка сертификата — достаточная причина остановиться.</p></div><div><h3>Структура страницы</h3><p>Проверь наличие правил, восстановления доступа и поддержки. Форма, состоящая только из логина, пароля и кнопки, требует дополнительной проверки.</p></div><div><h3>Платёжные просьбы</h3><p>Для обычного входа не требуются реквизиты карты, перевод на личный счёт или оплата за разблокировку. Такие требования нельзя выполнять.</p></div><div><h3>Коды подтверждения</h3><p>Одноразовый код вводится только в проверенной форме. Его не называют человеку из чата, даже если он представился сотрудником поддержки.</p></div></div></div></section>

  <section id="methods"><div class="wrap section"><h2>Телефон, почта и другие способы авторизации</h2><p>Используй тот идентификатор, который был подтверждён в существующем аккаунте. Номер вводится с правильным кодом страны и без случайных пробелов. Адрес почты проверяется целиком: автозамена на телефоне может подставить другой домен или старый сохранённый логин. Если менеджер паролей показывает несколько записей, сравни дату сохранения и домен, не перебирая все варианты подряд.</p><p>Несколько неудачных попыток могут временно ограничить авторизацию. В такой ситуации остановись, дождись окончания таймера и переходи к восстановлению. Постоянное повторение запроса не ускоряет разблокировку и усложняет диагностику. Если система предлагает подтверждение на старый номер, сначала выясни доступные способы восстановления, а не создавай новый профиль.</p><div class="warning"><strong>Важно.</strong> Новый аккаунт не является способом вернуть старый баланс, историю операций или бонусы. При пустом профиле первым делом проверь метод входа и идентификатор учётной записи.</div></div></section>

  <section id="restore"><div class="wrap section"><h2>Восстановление пароля и доступа</h2><p>Запускай восстановление только из проверенной формы входа. Укажи привязанный контакт и дождись одного сообщения. Если было запрошено несколько кодов, действительным обычно остаётся последний, поэтому не вводи старые комбинации. Проверь системное время телефона: значительное расхождение иногда мешает обработке временных кодов.</p><p>Новый пароль должен быть уникальным и не совпадать с паролем от почты. Лучше использовать длинную фразу или менеджер паролей. После восстановления заверши незнакомые сессии и проверь историю действий. Если доступ к привязанной почте также потерян, сначала восстанови почтовый ящик, потому что он часто является основным каналом подтверждения.</p><div class="steps"><article class="step"><span>1</span><h3>Один запрос</h3><p>Отправь форму восстановления один раз и дождись таймера. Повторяй только после его окончания.</p></article><article class="step"><span>2</span><h3>Последний код</h3><p>Используй только самое новое сообщение и никому не пересылай его содержимое.</p></article><article class="step"><span>3</span><h3>Проверка сессий</h3><p>После смены пароля заверши незнакомые подключения и проверь последние действия.</p></article></div></div></section>

  <section id="new-device"><div class="wrap section"><h2>Вход с нового телефона или компьютера</h2><p>Смена устройства не требует новой регистрации. Подготовь доступ к привязанной почте или номеру, установи актуальное системное время и используй личную сеть. После авторизации проверь список активных сессий. Если старое устройство потеряно, заверши его подключение и смени пароль.</p><p>Не переноси APK, профиль конфигурации или расширение браузера из неизвестного архива. На новом устройстве безопаснее заново открыть проверенный веб-адрес. Сохранённая копия приложения могла устареть или иметь другую подпись. Перед установкой сравни издателя, версию и требуемые разрешения.</p></div></section>

  <section id="mobile"><div class="wrap section"><h2>Вход с Android и iPhone</h2><p>В мобильном браузере логика входа та же: проверка домена, выбор привязанного контакта и подтверждение. Ярлык на домашнем экране всего лишь открывает сохранённый адрес и сам по себе не подтверждает подлинность страницы. Если ярлык ведёт на ошибку, открой адрес вручную в браузере и пересоздай ярлык только после проверки.</p><p>На Android установка APK может потребовать отдельного разрешения, но постоянное отключение системной защиты не требуется. На iPhone файл APK не работает. Если предлагается неизвестный профиль управления устройством, установка должна быть остановлена до проверки источника и назначения профиля.</p></div></section>

  <section id="errors"><div class="wrap section"><h2>Почему вход не работает: последовательная диагностика</h2><p>Сначала зафиксируй точный текст ошибки, время, устройство и способ входа. Затем проверь соединение и системное время, открой страницу в приватном окне и повтори действие один раз. Не очищай сразу все данные приложения и не отправляй несколько одинаковых запросов: это удаляет полезный контекст и может создать временное ограничение.</p><div class="checklist"><div><h3>Форма не загружается</h3><p>Проверь адрес и другую сеть. Если корень сайта открывается, а форма нет, сохрани код ошибки и время.</p></div><div><h3>Пароль отклонён</h3><p>Проверь раскладку и менеджер паролей. После нескольких попыток используй восстановление.</p></div><div><h3>Код не приходит</h3><p>Сверь контакт, папку со спамом, блокировку коротких номеров и таймер повторной отправки.</p></div><div><h3>Пустой аккаунт</h3><p>Сравни способ входа, идентификатор и валюту. Не выполняй операции до подтверждения профиля.</p></div></div><p>Если ошибка воспроизводится, подготовь для поддержки короткую последовательность действий: что открыл, какой способ входа выбрал, что ввёл без раскрытия секретов и какое сообщение получил. Такой отчёт разбирается быстрее, чем общее описание «не работает».</p></div></section>

  <section id="security"><div class="wrap section"><h2>Безопасность аккаунта после входа</h2><p>Используй уникальный пароль, блокировку экрана и двухфакторное подтверждение, если оно доступно. Не сохраняй авторизацию на общем устройстве. После работы заверши сессию, особенно если вход выполнялся не с личного телефона или компьютера.</p><p>Поддержке не нужны пароль, CVV, полный номер карты и одноразовый код. Для разбора обычно достаточно идентификатора аккаунта, времени события и номера операции. На скриншоте закрой лишние персональные данные. Любая просьба установить программу удалённого доступа или выполнить перевод ради разблокировки должна рассматриваться как риск.</p><div class="related"><a href="#address">Проверка адреса</a><a href="#restore">Восстановление пароля</a><a href="#new-device">Новое устройство</a><a href="#errors">Диагностика ошибок</a></div></div></section>

  <section id="faq"><div class="wrap section"><h2>Частые вопросы о входе Dragon Money</h2><div class="faq"><?php foreach ($faq as [$question, $answer]): ?><details><summary><?= htmlspecialchars($question) ?></summary><p><?= htmlspecialchars($answer) ?></p></details><?php endforeach; ?></div></div></section>

  <section id="result"><div class="wrap section"><h2>Короткий алгоритм</h2><p>Проверь конечный адрес, выбери исходный способ авторизации и введи данные только на подтверждённой странице. При ошибке не перебирай пароли и коды: запиши сообщение, дождись таймера и используй восстановление. После успешного входа сверь профиль и активные сессии. Эта последовательность одновременно снижает риск подмены страницы и помогает быстрее найти реальную причину проблемы.</p><div class="actions"><a class="btn" href="#login">Повторить инструкцию</a><a class="btn alt" href="/go/main" rel="nofollow sponsored">Перейти к партнёру ↗</a></div></div></section>
</main>
<footer><div class="wrap">18+ · Информационный справочник. Азартные игры связаны с риском потери денег. Партнёрская ссылка может приносить сайту вознаграждение.</div></footer>
</body>
</html>
