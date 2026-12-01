<?php
declare(strict_types=1);

session_start();
const DATA_DIR = __DIR__ . '/storage';
const ALLOWED_TABS = ['home', 'exhibits', 'visit', 'donate', 'admin'];

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0750, true);
}

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function load_json(string $name, array $fallback = []): array {
    $path = DATA_DIR . '/' . basename($name) . '.json';
    if (!is_file($path)) return $fallback;
    $contents = file_get_contents($path);
    $decoded = $contents === false ? null : json_decode($contents, true);
    return is_array($decoded) ? $decoded : $fallback;
}
function save_json(string $name, array $data): bool {
    $path = DATA_DIR . '/' . basename($name) . '.json';
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) return false;
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, $json . "\n") !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}
function defaults(): array {
    return [
        'info' => [
            'name' => 'Kanyigo Museum', 'tagline' => 'Buhaya Heritage · Tanzania',
            'introTitle' => 'Celebrating culture and humanity’s roots',
            'introText' => 'Discover the living heritage of Kanyigo Kuu and the remarkable history of the Buhaya community in the Kagera Region of northwestern Tanzania.',
            'mission' => 'To create a museum that meaningfully reflects and engages with the everyday lives of the Kanyigo Kuu community.',
            'vision' => 'To ensure that cultural heritage is owned, valued, and sustained by the present community of Kanyigo Kuu.',
            'email' => 'info@kanyigomuseum.com', 'location' => 'Kanyigo Kuu Ward, Missenyi, Kagera Region, Tanzania',
            'weekdayHours' => '9:00am–5:00pm', 'saturdayHours' => '9:00am–6:00pm', 'sundayHours' => '9:00am–12:00pm'
        ],
        'slides' => [
            ['id'=>'slide-1','image'=>'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&w=1600&q=85','title'=>'The Iron-Smelting Heritage','caption'=>'Discover the remarkable metalworking traditions of Buhaya.'],
            ['id'=>'slide-2','image'=>'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=1600&q=85','title'=>'Hand-Coiled Pottery','caption'=>'Explore ceramics made for community, celebration, and everyday life.'],
            ['id'=>'slide-3','image'=>'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=1600&q=85','title'=>'The Kagera Landscape','caption'=>'A heritage shaped by the people and landscapes of northwestern Tanzania.']
        ],
        'exhibits' => [
            ['id'=>'smelting','title'=>'Pre-Colonial Iron Smelting','short'=>'Explore the advanced metallurgy of ancient Buhaya.','description'=>'For generations, Buhaya metalworkers used shaft furnaces, clay bellows, and skilled knowledge to transform local iron ore into tools and objects. The practice connected technical expertise with community life and oral traditions.','highlights'=>['Wood-and-leather bellows (Olutambo)','Clay tuyères and iron ore samples','Finished tools and slag','Smelting songs and oral histories']],
            ['id'=>'pottery','title'=>'Traditional Pottery & Clayware','short'=>'Discover hand-coiled ceramics and their everyday roles.','description'=>'Buhaya clayware is known for its careful forms, incised patterns, and natural finishes. Vessels served practical, ceremonial, and communal purposes across generations.','highlights'=>['Ceremonial drinking vessels','Coiling and scraping tools','Clay pigments from local valleys','Cooking and storage pots']],
            ['id'=>'agriculture','title'=>'Agriculture & Food Processing','short'=>'Learn about farming, banana processing, and barkcloth.','description'=>'Kanyigo’s agroforestry traditions combine crops, trees, and local knowledge. Historic tools tell stories of food processing, soil stewardship, and skilled craft.','highlights'=>['Kibanja agroforestry models','Wooden banana-juice vats','Barkcloth tools and beaters','Pestles and stone mortars']],
            ['id'=>'archaeology','title'=>'Rockshelters & Archaeological Sites','short'=>'Explore archaeology from the Kagera River Basin.','description'=>'The nearby Kyabarongo and Nyabugaro rockshelters connect the region to a deep human past. Archaeological objects and field records help interpret these landscapes.','highlights'=>['Quartz scrapers and microliths','Early Iron Age pottery fragments','Kagera River Valley geology','Excavation maps and field notes']]
        ],
        'artifacts' => [
            ['id'=>'art-001','name'=>'Ritual Smelting Bellows','localName'=>'Olutambo','category'=>'smelting','age'=>'18th Century','material'=>'Mvule wood, goat hide, refractory clay','origin'=>'Kanyigo Kuu, Missenyi','description'=>'A dual-chambered wooden bellows used to pump air through clay tubes into a traditional iron forge.','ritual'=>'Smelting was regarded as a sacred act of creation; bellows were blessed before a furnace firing.'],
            ['id'=>'art-002','name'=>'Ceremonial Drinking Pot','localName'=>'Obunywasiki','category'=>'pottery','age'=>'Late 19th Century','material'=>'Alluvial clay, organic slip','origin'=>'Kera Ward, Kagera','description'=>'A communal vessel associated with local gatherings and shared traditions.','ritual'=>'Used in community gatherings and to mark agreements.'],
            ['id'=>'art-003','name'=>'Banana-Juice Extracting Vat','localName'=>'Eitaba','category'=>'agriculture','age'=>'Circa 1920','material'=>'Hollowed Podocarpus trunk','origin'=>'Missenyi District','description'=>'A wooden trough used in processing sweet bananas for juice.','ritual'=>'Associated with post-harvest thanksgiving celebrations.'],
            ['id'=>'art-004','name'=>'Thermo-Resistant Slag Core','localName'=>'Amariga','category'=>'smelting','age'=>'Approx. 1,500 years old','material'=>'Silicate and iron compounds','origin'=>'Kyabarongo Valley','description'=>'Fired material recovered from an ancient furnace site, offering evidence of historic ironworking.','ritual'=>'A remnant of traditional furnace technology.'],
            ['id'=>'art-005','name'=>'Barkcloth Ceremony Cloak','localName'=>'Omutasi','category'=>'agriculture','age'=>'Early 20th Century','material'=>'Mutuba tree fibre','origin'=>'Kanyigo Ward','description'=>'A cloth made by carefully harvesting tree bark, boiling it, then beating it into a soft material.','ritual'=>'Worn by elders and community leaders during important ceremonies.'],
            ['id'=>'art-006','name'=>'Quartz Scraper','localName'=>'Ekisansiro','category'=>'archaeology','age'=>'Late Stone Age','material'=>'Vitreous quartz','origin'=>'Nyabugaro Rockshelter','description'=>'A finely worked stone tool with a sharp edge, used for hide preparation and woodworking.','ritual'=>'A practical hunting and gathering implement.'],
            ['id'=>'art-007','name'=>'Incised Urn Fragment','localName'=>'Ekinyigo','category'=>'pottery','age'=>'14th Century','material'=>'Iron-rich silt','origin'=>'Kagera Overlook','description'=>'A pottery rim fragment decorated with grid and herringbone patterns.','ritual'=>'Part of the region’s archaeological record.']
        ],
        'faqs' => [
            ['question'=>'What are the museum opening hours?','answer'=>'Monday to Friday, 9:00am–5:00pm; Saturday, 9:00am–6:00pm; Sunday, 9:00am–12:00pm. Please contact the museum to confirm before travelling.'],
            ['question'=>'How can I book a visit?','answer'=>'Use the Visit page to request a date, time, group size, and tour interests. Your pass is a booking request, not a confirmed admission until the museum contacts you.'],
            ['question'=>'Is general admission free?','answer'=>'General admission is listed as free. Research and school group contributions may apply; contact the museum to confirm current arrangements.'],
            ['question'=>'Where is the museum?','answer'=>'Kanyigo Kuu Ward, Missenyi District, Kagera Region, Tanzania.']
        ]
    ];
}
$seed = defaults();
foreach (['info','slides','exhibits','artifacts','faqs'] as $key) {
    if (!is_file(DATA_DIR . '/' . $key . '.json')) save_json($key, $seed[$key]);
}
$info = load_json('info', $seed['info']);
$slides = load_json('slides', $seed['slides']);
$exhibits = load_json('exhibits', $seed['exhibits']);
$artifacts = load_json('artifacts', $seed['artifacts']);
$bookings = load_json('bookings');
$donations = load_json('donations');
$subscribers = load_json('subscribers');
$faqs = load_json('faqs', $seed['faqs']);

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function flash(string $message, string $kind='success'): void { $_SESSION['flash'] = ['message'=>$message,'kind'=>$kind]; }
function redirect_to(string $tab='home', array $params=[]): never {
    $query = http_build_query(array_merge(['tab'=>$tab], $params));
    header('Location: index.php?' . $query, true, 303); exit;
}

$tab = (string)($_GET['tab'] ?? 'home');
if (!in_array($tab, ALLOWED_TABS, true)) $tab = 'home';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','sw'], true)) $_SESSION['lang'] = $_GET['lang'];
$lang = $_SESSION['lang'] ?? 'en';
$notice = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals((string)$_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400); $error = 'That form expired. Please reload and try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'subscribe') {
            $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            if (!$email) { flash('Please enter a valid email address.', 'error'); }
            else {
                $list = load_json('subscribers');
                if (!in_array($email, $list, true)) { array_unshift($list, $email); save_json('subscribers', $list); }
                flash('Thank you for subscribing.');
            }
            redirect_to('home');
        }
        if ($action === 'booking') {
            $name = trim((string)($_POST['name'] ?? '')); $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $date = (string)($_POST['date'] ?? ''); $group = max(1, min(30, (int)($_POST['groupSize'] ?? 1)));
            $type = (string)($_POST['ticketType'] ?? 'General');
            $types = ['General'=>0,'Student'=>0,'Researcher'=>25000,'Group_School'=>40000];
            $dateObj = DateTime::createFromFormat('Y-m-d', $date);
            if (!$name || !$email || !$dateObj || $dateObj->format('Y-m-d') !== $date || $date < date('Y-m-d') || !isset($types[$type])) {
                flash('Check your name, email, visit date, and admission type.', 'error'); redirect_to('visit');
            }
            $id = 'KNY-' . str_replace('-', '', $date) . '-' . strtoupper(bin2hex(random_bytes(2)));
            $tours = array_values(array_intersect((array)($_POST['tours'] ?? []), ['Pre-Colonial Iron Smelting','Buhaya Pottery & Ceramics','Local Agricultural Processing Innovations','Kyabarongo & Nyabugaro Archaeological Tour']));
            $record = ['id'=>$id,'name'=>$name,'email'=>$email,'date'=>$date,'timeSlot'=>substr((string)($_POST['timeSlot'] ?? ''),0,100),'ticketType'=>$type,'groupSize'=>$group,'requestedTours'=>$tours,'specialNeeds'=>isset($_POST['specialNeeds']),'totalAmount'=>$types[$type]*$group,'status'=>'Request received — awaiting museum confirmation','created_at'=>date(DATE_ATOM)];
            $bookings = load_json('bookings'); array_unshift($bookings,$record); save_json('bookings',$bookings);
            $_SESSION['ticket'] = $record; redirect_to('visit',['receipt'=>'booking']);
        }
        if ($action === 'donation') {
            $name = trim((string)($_POST['name'] ?? '')); $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT); $cause = (string)($_POST['cause'] ?? '');
            $causes = ['Furnace Reconstruction','Kibanja Agroforestry Gardens','Kihaya Dialect & Audio Archiving','General Museum Operations'];
            if (!$name || !$email || !$amount || $amount < 2000 || !in_array($cause,$causes,true)) { flash('Please provide valid contact details, a fund, and an amount of at least 2,000 TZS.', 'error'); redirect_to('donate'); }
            $id = 'DON-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $record = ['id'=>$id,'name'=>$name,'email'=>$email,'amount'=>$amount,'currency'=>'TZS','cause'=>$cause,'message'=>mb_substr(trim((string)($_POST['message'] ?? '')),0,140),'showPublic'=>isset($_POST['showPublic']),'paymentMethod'=>'Bank / Mobile Money — contact museum for verified details','status'=>'Pledge recorded; payment not processed','date'=>date('Y-m-d'),'created_at'=>date(DATE_ATOM)];
            $donations = load_json('donations'); array_unshift($donations,$record); save_json('donations',$donations);
            $_SESSION['donation_receipt'] = $record; redirect_to('donate',['receipt'=>'donation']);
        }
        if ($action === 'admin_login') {
            $configured = (string)getenv('KMUSEUM_ADMIN_PASSWORD');
            if ($configured !== '' && password_verify((string)($_POST['password'] ?? ''), $configured)) {
                session_regenerate_id(true); $_SESSION['admin'] = true; flash('Signed in to the curator panel.');
            } else { flash('Sign-in failed. Check the hosting environment password setting.', 'error'); }
            redirect_to('admin');
        }
        if ($action === 'admin_logout') { unset($_SESSION['admin']); session_regenerate_id(true); flash('You have signed out.'); redirect_to('home'); }
        if ($action === 'admin_save_info' && !empty($_SESSION['admin'])) {
            $newInfo = $info;
            foreach (array_keys($seed['info']) as $field) $newInfo[$field] = trim((string)($_POST[$field] ?? $info[$field] ?? ''));
            save_json('info',$newInfo); flash('Museum information saved.'); redirect_to('admin',['section'=>'info']);
        }
        if ($action === 'admin_add_slide' && !empty($_SESSION['admin'])) {
            $url = filter_var(trim((string)($_POST['image'] ?? '')), FILTER_VALIDATE_URL); $title = trim((string)($_POST['title'] ?? ''));
            if (!$url || !in_array(strtolower((string)parse_url($url, PHP_URL_SCHEME)),['http','https'],true) || !$title) flash('Provide a valid HTTPS image URL and title.','error');
            else { $slides=load_json('slides'); $slides[]=['id'=>'slide-'.bin2hex(random_bytes(4)),'image'=>$url,'title'=>$title,'caption'=>trim((string)($_POST['caption']??''))]; save_json('slides',$slides); flash('Slide added.'); }
            redirect_to('admin',['section'=>'slides']);
        }
        if ($action === 'admin_delete' && !empty($_SESSION['admin'])) {
            $kind=(string)($_POST['kind']??''); $id=(string)($_POST['id']??''); $file=['slides'=>'slides','artifacts'=>'artifacts','bookings'=>'bookings','donations'=>'donations'][$kind]??'';
            if ($file) { $list=load_json($file); $list=array_values(array_filter($list,fn($row)=> (string)($row['id']??'')!==$id)); save_json($file,$list); flash('Record removed.'); }
            redirect_to('admin',['section'=>in_array($kind,['bookings','donations'],true)?'ledger':$kind]);
        }
        if ($action === 'admin_add_artifact' && !empty($_SESSION['admin'])) {
            $name=trim((string)($_POST['name']??'')); $description=trim((string)($_POST['description']??''));
            if (!$name||!$description) flash('Artifact name and description are required.','error');
            else { $list=load_json('artifacts'); $list[]=['id'=>'art-'.bin2hex(random_bytes(4)),'name'=>$name,'localName'=>trim((string)($_POST['localName']??'')),'category'=>(string)($_POST['category']??'smelting'),'age'=>trim((string)($_POST['age']??'')),'material'=>trim((string)($_POST['material']??'')),'origin'=>trim((string)($_POST['origin']??'')),'description'=>$description,'ritual'=>trim((string)($_POST['ritual']??''))]; save_json('artifacts',$list); flash('Artifact added.'); }
            redirect_to('admin',['section'=>'artifacts']);
        }
    }
}

$info=load_json('info',$seed['info']); $slides=load_json('slides',$seed['slides']); $exhibits=load_json('exhibits',$seed['exhibits']); $artifacts=load_json('artifacts',$seed['artifacts']); $bookings=load_json('bookings'); $donations=load_json('donations'); $subscribers=load_json('subscribers');
$activeExhibit=(string)($_GET['exhibit']??($exhibits[0]['id']??''));
$activeExhibitData=null; foreach($exhibits as $x) if(($x['id']??'')===$activeExhibit)$activeExhibitData=$x;
$category=(string)($_GET['category']??'all'); $filteredArtifacts=array_values(array_filter($artifacts,fn($a)=>$category==='all'||($a['category']??'')===$category));
$selectedId=(string)($_GET['artifact']??($filteredArtifacts[0]['id']??'')); $selectedArtifact=null; foreach($filteredArtifacts as $a)if(($a['id']??'')===$selectedId)$selectedArtifact=$a; if(!$selectedArtifact)$selectedArtifact=$filteredArtifacts[0]??null;
$ticket=$_SESSION['ticket']??null; $donationReceipt=$_SESSION['donation_receipt']??null;
$adminSection=(string)($_GET['section']??'info');
function nav_link(string $tab,string $label,string $current): string { return '<a class="nav-link '.($tab===$current?'active':'').'" href="?tab='.e($tab).'">'.e($label).'</a>'; }
function money(mixed $amount): string { return number_format((float)$amount).' TZS'; }
?><!doctype html>
<html lang="<?= $lang==='sw'?'sw':'en' ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="Discover Buhaya heritage at Kanyigo Museum in Kagera, Tanzania."><title><?= e($info['name']??'Kanyigo Museum') ?> · Buhaya Heritage</title><link rel="stylesheet" href="assets/style.css"><script defer src="assets/app.js"></script></head><body>
<header class="site-header"><a class="brand" href="?tab=home"><span class="brand-mark">⌂</span><span><b><?= e($info['name']??'Kanyigo Museum') ?></b><small><?= e($info['tagline']??'Buhaya Heritage · Tanzania') ?></small></span></a><button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button><nav class="main-nav"><?= nav_link('home','Home',$tab) ?><?= nav_link('exhibits','Exhibits',$tab) ?><?= nav_link('visit','Plan a Visit',$tab) ?><?= nav_link('donate','Support Us',$tab) ?><a class="lang" href="?tab=<?=e($tab)?>&lang=<?=$lang==='en'?'sw':'en'?>"><?=$lang==='en'?'SW':'EN'?></a></nav></header>
<main class="container">
<?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?>
<?php if($notice): ?><div class="notice <?=e($notice['kind']??'success')?>"><?=e($notice['message']??'')?></div><?php endif; ?>
<?php if($tab==='home'): ?>
<section class="carousel" data-carousel><?php if($slides): foreach($slides as $i=>$slide): ?><article class="slide <?=$i===0?'shown':''?>" style="background-image:linear-gradient(90deg,rgba(23,18,14,.72),rgba(23,18,14,.1)),url('<?=e($slide['image'])?>')"><div class="slide-copy"><span class="eyebrow">Kanyigo Museum · Collection <?=($i+1)?> / <?=count($slides)?></span><h1><?=e($slide['title'])?></h1><p><?=e($slide['caption'])?></p><a class="button" href="?tab=exhibits">Explore the galleries</a></div></article><?php endforeach; ?><div class="carousel-controls"><button data-prev aria-label="Previous slide">‹</button><button data-next aria-label="Next slide">›</button></div><div class="dots"><?php foreach($slides as $i=>$s): ?><button data-dot="<?=$i?>" aria-label="Go to slide <?=$i+1?>"></button><?php endforeach; ?></div><?php else: ?><div class="slide-empty">Add collection images from the curator panel.</div><?php endif; ?></section>
<section class="welcome grid-two"><div><span class="eyebrow brown">Buhaya Heritage · Tanzania</span><h2><?=e($info['introTitle']??'')?></h2><p><?=nl2br(e($info['introText']??''))?></p><div class="button-row"><a class="button" href="?tab=exhibits">Explore exhibits</a><a class="button secondary" href="?tab=visit">Plan your visit</a></div></div><aside class="spotlight"><span class="eyebrow">A living archive</span><h3>Stories held by a community</h3><p>Explore metalworking, pottery, agriculture, and archaeology through objects and local knowledge.</p><ul><li>100+ heritage artifacts</li><li>Four permanent galleries</li><li>Located in Missenyi, Kagera</li></ul></aside></section>
<section class="stats"><div><strong><?=count($artifacts)?>+</strong><span>Featured artifacts</span></div><div><strong><?=count($exhibits)?></strong><span>Museum galleries</span></div><div><strong>Free</strong><span>General admission</span></div><div><strong>2021</strong><span>Established</span></div></section>
<section class="grid-two values"><article class="card"><span class="icon">◉</span><h3>Our Vision</h3><p><?=e($info['vision']??'')?></p></article><article class="card"><span class="icon">✳</span><h3>Our Mission</h3><p><?=e($info['mission']??'')?></p></article></section>
<section class="card timeline"><span class="eyebrow brown">Curator chronology</span><h2>Key historical epochs</h2><div class="timeline-row"><span>500 BCE – 500 CE</span><div><h3>Iron Age metallurgy & coiled ceramics</h3><p>Regional craft traditions reflect generations of experimentation, skill, and exchange.</p></div></div><div class="timeline-row"><span>12th – 18th Century</span><div><h3>Sustainable Kibanja agroforestry</h3><p>Banana and coffee landscapes show how local farming knowledge shaped community life.</p></div></div><div class="timeline-row"><span>2021 & beyond</span><div><h3>Launching the living archives</h3><p>The museum brings together heritage, community education, and preservation in Kanyigo.</p></div></div></section>
<section class="location grid-two"><div><span class="eyebrow brown">Find us</span><h2>Visit Kanyigo Museum</h2><p><?=e($info['location']??'')?></p><p>About 45 km north of Bukoba, via the Bukoba–Mutukula Highway toward Kanyigo Ward.</p><p><b>Nearby:</b> Kyabarongo Rockshelter · Nyabugaro Rockshelter · Mutukula border</p><a class="text-link" target="_blank" rel="noopener" href="https://maps.app.goo.gl/gwqF6inj8SnLAC9k8">Open directions ↗</a></div><div class="map-card"><span class="map-pin">●</span><b>Kanyigo Kuu</b><small>Missenyi · Kagera · Tanzania</small></div></section>
<?php elseif($tab==='exhibits'): ?>
<section class="page-heading"><span class="eyebrow brown">Permanent installations</span><h1>Museum galleries</h1><p>Choose a gallery to discover its history and highlights, then browse the artifact collection.</p></section><div class="tabs"><?php foreach($exhibits as $ex): ?><a class="tab-pill <?=$activeExhibit===($ex['id']??'')?'selected':''?>" href="?tab=exhibits&exhibit=<?=e($ex['id'])?>#gallery"><?=e($ex['title'])?></a><?php endforeach; ?></div>
<?php if($activeExhibitData): ?><section class="gallery-detail grid-two" id="gallery"><div><span class="eyebrow brown">Gallery · <?=e($activeExhibitData['id'])?></span><h2><?=e($activeExhibitData['title'])?></h2><p><?=e($activeExhibitData['description'])?></p><h3>Highlights</h3><ul class="highlight-list"><?php foreach(($activeExhibitData['highlights']??[]) as $item): ?><li><?=e($item)?></li><?php endforeach; ?></ul></div><aside class="quote-card"><span class="eyebrow">Curator insight</span><blockquote>“Our heritage connects practical knowledge, community life, and the landscape around us.”</blockquote><small>— Kanyigo Museum</small></aside></section><?php endif; ?>
<section class="artifact-section"><div class="section-title"><div><span class="eyebrow brown">Collection cabinet</span><h2>Artifact explorer</h2></div><div class="filters"><?php foreach(['all','smelting','pottery','agriculture','archaeology'] as $cat): ?><a class="filter <?=$category===$cat?'selected':''?>" href="?tab=exhibits&category=<?=e($cat)?>"><?=e(ucfirst($cat))?></a><?php endforeach; ?></div></div><div class="artifact-layout"><div class="artifact-list"><?php foreach($filteredArtifacts as $a): ?><a class="artifact-card <?=$selectedArtifact&&$selectedArtifact['id']===$a['id']?'selected':''?>" href="?tab=exhibits&category=<?=e($category)?>&artifact=<?=e($a['id'])?>#artifacts"><span class="eyebrow brown"><?=e($a['category'])?></span><h3><?=e($a['name'])?></h3><i><?=e($a['localName'])?></i><small><?=e($a['age'])?></small></a><?php endforeach; ?></div><?php if($selectedArtifact): ?><aside class="card artifact-detail" id="artifacts"><span class="eyebrow brown">Selected specimen</span><h2><?=e($selectedArtifact['name'])?></h2><p class="local-name">Local name: <?=e($selectedArtifact['localName']??'—')?></p><p><?=e($selectedArtifact['description'])?></p><?php if(!empty($selectedArtifact['ritual'])):?><blockquote><?=e($selectedArtifact['ritual'])?></blockquote><?php endif; ?><dl><dt>Age</dt><dd><?=e($selectedArtifact['age'])?></dd><dt>Material</dt><dd><?=e($selectedArtifact['material'])?></dd><dt>Origin</dt><dd><?=e($selectedArtifact['origin'])?></dd></dl></aside><?php endif; ?></div></section>
<section class="card faq"><span class="eyebrow brown">Visitor information</span><h2>Frequently asked questions</h2><?php foreach($faqs as $faq): ?><details><summary><?=e($faq['question'])?></summary><p><?=e($faq['answer'])?></p></details><?php endforeach; ?></section>
<?php elseif($tab==='visit'): ?>
<section class="page-heading"><span class="eyebrow brown">Plan your visit</span><h1>A cultural pass to Kanyigo</h1><p>Request a visit slot. The museum will contact you to confirm availability; this form does not guarantee a reservation.</p></section><div class="visit-facts"><article class="card"><span class="eyebrow brown">Opening hours</span><p>Monday–Friday <b><?=e($info['weekdayHours']??'')?></b></p><p>Saturday <b><?=e($info['saturdayHours']??'')?></b></p><p>Sunday <b><?=e($info['sundayHours']??'')?></b></p></article><article class="card"><span class="eyebrow brown">Admission</span><h3>General admission is free</h3><p>Research and school group contributions may apply. Contact us for current arrangements.</p></article><article class="card"><span class="eyebrow brown">Field advice</span><p>Wear walking shoes for outdoor trails. School groups should book in advance. Contact us about access needs.</p></article></div>
<?php if(isset($_GET['receipt'])&&$ticket): ?><section class="receipt"><span class="eyebrow brown">Request received</span><h2>Your visit request</h2><p>Keep this request code. The museum must confirm your visit separately.</p><div class="receipt-code"><?=e($ticket['id'])?></div><p><b><?=e($ticket['name'])?></b> · <?=e($ticket['date'])?> · <?=e($ticket['timeSlot'])?></p><p><?=e($ticket['groupSize'])?> visitor(s) · <?=e($ticket['ticketType'])?></p><p class="notice warning"><?=e($ticket['status'])?></p><button class="button" onclick="window.print()">Print pass</button></section><?php else: ?>
<form class="form-card" method="post"><input type="hidden" name="action" value="booking"><?=csrf_field()?><span class="eyebrow brown">Booking desk</span><h2>Request a visit</h2><div class="form-grid"><label>Full name<input name="name" required maxlength="120" autocomplete="name"></label><label>Email address<input name="email" type="email" required maxlength="190" autocomplete="email"></label><label>Visit date<input name="date" type="date" min="<?=date('Y-m-d')?>" required></label><label>Preferred session<select name="timeSlot"><option>Morning (9:00am–1:00pm)</option><option>Afternoon (1:00pm–5:00pm)</option></select></label><label>Admission type<select name="ticketType"><option value="General">General · Free</option><option value="Student">Student/Academic · Free</option><option value="Researcher">Archival research · 25,000 TZS per person</option><option value="Group_School">School group · 40,000 TZS per person</option></select></label><label>Group size<input name="groupSize" type="number" min="1" max="30" value="1" required></label></div><fieldset><legend>Galleries you’d like to explore</legend><?php foreach(['Pre-Colonial Iron Smelting','Buhaya Pottery & Ceramics','Local Agricultural Processing Innovations','Kyabarongo & Nyabugaro Archaeological Tour'] as $tour): ?><label class="check"><input type="checkbox" name="tours[]" value="<?=e($tour)?>"> <?=e($tour)?></label><?php endforeach; ?></fieldset><label class="check"><input type="checkbox" name="specialNeeds"> I need step-free assistance or translation support</label><button class="button" type="submit">Request visit pass →</button></form><?php endif; ?>
<?php elseif($tab==='donate'): ?>
<section class="page-heading"><span class="eyebrow brown">Support cultural preservation</span><h1>Keep Buhaya’s heritage alive</h1><p>Your pledge helps preserve artifacts, local knowledge, and community education. Secure payments are not processed on this website.</p></section><section class="campaigns"><article class="card"><span class="eyebrow brown">Preservation fund</span><h3>Ancient Furnace Reconstruction</h3><p>Support conservation and interpretation of historic ironworking traditions.</p><div class="progress"><span style="width:61%"></span></div><small>Campaign information — confirm current targets with the museum.</small></article><article class="card"><span class="eyebrow brown">Community landscapes</span><h3>Kibanja Agroforestry Gardens</h3><p>Help document and care for traditional banana and coffee agroforestry systems.</p><div class="progress"><span style="width:76%"></span></div><small>Campaign information — confirm current targets with the museum.</small></article><article class="card"><span class="eyebrow brown">Living language</span><h3>Kihaya Dialect & Audio Archiving</h3><p>Help record oral histories, stories, and local knowledge with community consent.</p><div class="progress"><span style="width:51%"></span></div><small>Campaign information — confirm current targets with the museum.</small></article></section>
<?php if(isset($_GET['receipt'])&&$donationReceipt): ?><section class="receipt"><span class="eyebrow brown">Pledge recorded</span><h2>Asante sana, <?=e($donationReceipt['name'])?>.</h2><p>Reference: <b><?=e($donationReceipt['id'])?></b></p><p><?=money($donationReceipt['amount'])?> for <?=e($donationReceipt['cause'])?></p><p class="notice warning">This is a pledge only. No payment has been taken. Contact <?=e($info['email']??'the museum')?> for verified payment instructions.</p><button class="button" onclick="window.print()">Print pledge</button></section><?php else: ?>
<div class="donate-grid"><form class="form-card" method="post"><input type="hidden" name="action" value="donation"><?=csrf_field()?><span class="eyebrow brown">Contribution desk</span><h2>Make a pledge</h2><label>Your name<input name="name" required maxlength="120"></label><label>Email address<input name="email" type="email" required maxlength="190"></label><label>Direct pledge to<select name="cause"><option>Furnace Reconstruction</option><option>Kibanja Agroforestry Gardens</option><option>Kihaya Dialect & Audio Archiving</option><option>General Museum Operations</option></select></label><label>Amount (TZS)<input name="amount" type="number" min="2000" step="1000" value="25000" required></label><label>Message (optional)<textarea name="message" maxlength="140" rows="3"></textarea></label><label class="check"><input name="showPublic" type="checkbox" checked> Show my name and pledge on the community wall</label><button class="button" type="submit">Record pledge</button><small>Do not enter card numbers, CVV, PINs, or mobile money passwords here.</small></form><aside class="card community"><span class="eyebrow brown">Community wall</span><h2>Supporters</h2><?php $publicDonations=array_values(array_filter($donations,fn($d)=>!empty($d['showPublic']))); if(!$publicDonations): ?><p>Be the first to share a pledge.</p><?php else: foreach(array_slice($publicDonations,0,8) as $d): ?><article class="donor"><b><?=e($d['name'])?></b><strong><?=money($d['amount'])?></strong><p><?=e($d['message']??'Supporting local heritage.')?></p><small><?=e($d['cause'])?></small></article><?php endforeach; endif; ?><hr><p><b>Bank transfer / mobile money:</b> Ask the museum for verified current details before sending funds.</p></aside></div><?php endif; ?>
<?php elseif($tab==='admin'): ?>
<section class="page-heading"><span class="eyebrow brown">Museum staff</span><h1>Curator panel</h1></section>
<?php if(empty($_SESSION['admin'])): $adminPasswordConfigured=(string)getenv('KMUSEUM_ADMIN_PASSWORD')!==''; ?><form class="form-card narrow" method="post"><input type="hidden" name="action" value="admin_login"><?=csrf_field()?><h2>Staff sign in</h2><?php if(!$adminPasswordConfigured): ?><p class="notice warning">Set a strong <code>KMUSEUM_ADMIN_PASSWORD</code> environment variable in your hosting panel before accessing admin.</p><?php endif; ?><label>Admin password<input type="password" name="password" autocomplete="current-password" required></label><button class="button" type="submit">Sign in</button></form><?php else: ?>
<div class="admin-head"><p>Signed in. Site data is saved in protected JSON files under <code>storage/</code>.</p><form method="post"><input type="hidden" name="action" value="admin_logout"><?=csrf_field()?><button class="button secondary" type="submit">Sign out</button></form></div><div class="admin-layout"><aside class="admin-menu"><?php foreach(['info'=>'Museum information','slides'=>'Slideshow','artifacts'=>'Artifacts','ledger'=>'Bookings & donations'] as $key=>$label): ?><a class="<?=$adminSection===$key?'selected':''?>" href="?tab=admin&section=<?=$key?>"><?=e($label)?></a><?php endforeach; ?></aside><section class="card admin-panel">
<?php if($adminSection==='info'): ?><h2>General site information</h2><form method="post"><input type="hidden" name="action" value="admin_save_info"><?=csrf_field()?><?php foreach($seed['info'] as $key=>$default): ?><label><?=e(ucfirst(preg_replace('/([A-Z])/',' $1',$key)))?><?php if(in_array($key,['introText','mission','vision'],true)): ?><textarea name="<?=e($key)?>" rows="3"><?=e($info[$key]??$default)?></textarea><?php else: ?><input name="<?=e($key)?>" value="<?=e($info[$key]??$default)?>" required></label><?php endif; ?></label><?php endforeach; ?><button class="button">Save information</button></form>
<?php elseif($adminSection==='slides'): ?><h2>Slideshow images</h2><form method="post" class="admin-add"><input type="hidden" name="action" value="admin_add_slide"><?=csrf_field()?><label>Title<input name="title" required></label><label>Image URL (HTTPS)<input name="image" type="url" required></label><label>Caption<input name="caption"></label><button class="button">Add slide</button></form><?php foreach($slides as $s): ?><div class="ledger-row"><img src="<?=e($s['image'])?>" alt="" width="72"><b><?=e($s['title'])?></b><form method="post" onsubmit="return confirm('Remove this slide?')"><input type="hidden" name="action" value="admin_delete"><input type="hidden" name="kind" value="slides"><input type="hidden" name="id" value="<?=e($s['id'])?>"><?=csrf_field()?><button class="danger">Remove</button></form></div><?php endforeach; ?>
<?php elseif($adminSection==='artifacts'): ?><h2>Artifact collection</h2><form method="post" class="admin-add"><input type="hidden" name="action" value="admin_add_artifact"><?=csrf_field()?><label>Artifact name<input name="name" required></label><label>Local name<input name="localName"></label><label>Category<select name="category"><option>smelting</option><option>pottery</option><option>agriculture</option><option>archaeology</option></select></label><label>Age<input name="age"></label><label>Material<input name="material"></label><label>Origin<input name="origin"></label><label>Description<textarea name="description" required></textarea></label><label>Ritual / cultural note<input name="ritual"></label><button class="button">Add artifact</button></form><?php foreach($artifacts as $a): ?><div class="ledger-row"><div><b><?=e($a['name'])?></b><small><?=e($a['category'])?> · <?=e($a['age'])?></small></div><form method="post" onsubmit="return confirm('Remove this artifact?')"><input type="hidden" name="action" value="admin_delete"><input type="hidden" name="kind" value="artifacts"><input type="hidden" name="id" value="<?=e($a['id'])?>"><?=csrf_field()?><button class="danger">Remove</button></form></div><?php endforeach; ?>
<?php else: ?><h2>Bookings & pledges</h2><div class="stats compact"><div><strong><?=count($bookings)?></strong><span>Visit requests</span></div><div><strong><?=count($donations)?></strong><span>Pledges</span></div><div><strong><?=count($subscribers)?></strong><span>Subscribers</span></div></div><h3>Visit requests</h3><?php if(!$bookings)echo '<p>No visit requests yet.</p>'; foreach($bookings as $b): ?><div class="ledger-row"><div><b><?=e($b['name'])?></b><small><?=e($b['id'])?> · <?=e($b['date'])?> · <?=e($b['email'])?></small></div><div><?=e($b['groupSize'])?> guests · <?=e($b['ticketType'])?></div><form method="post" onsubmit="return confirm('Delete this booking?')"><input type="hidden" name="action" value="admin_delete"><input type="hidden" name="kind" value="bookings"><input type="hidden" name="id" value="<?=e($b['id'])?>"><?=csrf_field()?><button class="danger">Delete</button></form></div><?php endforeach; ?><h3>Donation pledges</h3><?php if(!$donations)echo '<p>No pledges yet.</p>'; foreach($donations as $d): ?><div class="ledger-row"><div><b><?=e($d['name'])?> · <?=money($d['amount'])?></b><small><?=e($d['id'])?> · <?=e($d['cause'])?> · <?=e($d['status'])?></small></div><form method="post" onsubmit="return confirm('Delete this pledge?')"><input type="hidden" name="action" value="admin_delete"><input type="hidden" name="kind" value="donations"><input type="hidden" name="id" value="<?=e($d['id'])?>"><?=csrf_field()?><button class="danger">Delete</button></form></div><?php endforeach; ?><h3>Newsletter subscribers</h3><div class="subscriber-list"><?php foreach($subscribers as $email): ?><span><?=e($email)?></span><?php endforeach; ?></div><?php endif; ?></section></div><?php endif; ?>
<?php endif; ?>
</main>
<footer class="site-footer"><div class="footer-grid"><div><a class="brand" href="?tab=home"><span class="brand-mark">⌂</span><span><b><?=e($info['name']??'Kanyigo Museum')?></b><small><?=e($info['tagline']??'')?></small></span></a><p>Preserving Buhaya heritage and sharing the stories of Kanyigo, Missenyi, and Kagera.</p></div><div><span class="eyebrow brown">Contact</span><p><?=e($info['location']??'')?></p><a href="mailto:<?=e($info['email']??'')?>"><?=e($info['email']??'')?></a></div><div><span class="eyebrow brown">Newsletter</span><p>Occasional news from the museum.</p><form method="post" class="subscribe-form"><input type="hidden" name="action" value="subscribe"><?=csrf_field()?><input type="email" name="email" placeholder="Your email address" required aria-label="Email address"><button type="submit">Subscribe</button></form></div></div><div class="footer-bottom"><button class="admin-trigger" type="button" data-admin-trigger>© <?=date('Y')?> <?=e($info['name']??'Kanyigo Museum')?> · All rights reserved</button><a href="?tab=admin">Staff access</a><span>Kanyigo Kuu · Kagera · Tanzania</span></div></footer>
</body></html>
