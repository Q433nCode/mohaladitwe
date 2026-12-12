<?php
require __DIR__ . '/includes/site.php';

$page = $_GET['page'] ?? 'home';
$validPages = ['home', 'about', 'admissions', 'results', 'news', 'gallery', 'contact', 'notices'];

if (!in_array($page, $validPages, true)) {
    $page = 'home';
}

$announcements = array_slice(array_reverse(read_items('announcements.json')), 0, 6);
$photos = array_reverse(read_items('photos.json'));
$notices = array_reverse(read_items('notices.json'));
$lang = site_lang();
$titles = [
    'home' => t('Welcome', 'Rea u amohela'),
    'about' => t('About the school', 'Ka sekolo'),
    'admissions' => t('Admissions', 'Kamohelo ea baithuti'),
    'results' => t('Matric results', 'Liphetho tsa materiki'),
    'news' => t('News & events', 'Litaba le liketsahalo'),
    'gallery' => t('Photo gallery', 'Pokello ea linepe'),
    'contact' => t('Contact us', 'Ikopanye le rona'),
    'notices' => t('Forms & notices', 'Liforomo le litsebiso'),
];
?>
<!doctype html>
<html lang="<?= $lang === 'st' ? 'st-ZA' : 'en-ZA' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#123f33">
    <title><?= h($titles[$page]) ?> | Mohaladitwe Secondary School</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topline">
    <div class="wrap topinner">
        <span><?= t('Public no-fee school · Grades 8–12','Sekolo sa sechaba se sa lefelloeng · Limaraka tsa 8–12') ?></span>
        <div class="top-actions">
            <a href="tel:+27587136659"><?= t('Call the school','Letsetsa sekolo') ?>: +27 58 713 6659</a>
            <span class="language-switch">
                <a href="<?= h(language_href('en',$page)) ?>" <?= $lang==='en'?'aria-current="true"':'' ?>>English</a>
                <span aria-hidden="true">|</span>
                <a href="<?= h(language_href('st',$page)) ?>" <?= $lang==='st'?'aria-current="true"':'' ?>>Sesotho</a>
            </span>
        </div>
    </div>
</div>
<header class="site-header">
    <div class="wrap headinner">
        <a class="brand" href="<?= h(page_href('home')) ?>">
            <span class="crest" aria-hidden="true">M</span>
            <span>
                <strong>Mohaladitwe</strong>
                <small><?= t('SECONDARY SCHOOL · QWAQWA','SEKOLO SE PHAHAMENG · QWAQWA') ?></small>
            </span>
        </a>
        <button class="menu-button" aria-expanded="false" aria-controls="main-nav"><?= t('Menu','Lenane') ?></button>
        <nav id="main-nav" class="nav">
            <a href="<?= h(page_href('home')) ?>" <?= $page==='home'?'aria-current="page"':'' ?>><?= t('Home','Lehae') ?></a>
            <a href="<?= h(page_href('about')) ?>"><?= t('About','Ka rona') ?></a>
            <a href="<?= h(page_href('admissions')) ?>"><?= t('Admissions','Kamohelo') ?></a>
            <a href="<?= h(page_href('results')) ?>"><?= t('Matric results','Liphetho tsa materiki') ?></a>
            <a href="<?= h(page_href('news')) ?>"><?= t('News','Litaba') ?></a>
            <a href="<?= h(page_href('gallery')) ?>"><?= t('Gallery','Linepe') ?></a>
            <a href="<?= h(page_href('notices')) ?>"><?= t('Notices','Litsebiso') ?></a>
            <a class="nav-contact" href="<?= h(page_href('contact')) ?>"><?= t('Contact','Ikopanye') ?></a>
        </nav>
    </div>
</header>
<main>
<?php if ($page==='home'): ?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">MAKWANE · PHUTHADITJHABA · FREE STATE</p>
            <h1><?= t('Learning today.','Ithute kajeno.') ?><br><em><?= t('Leading tomorrow.','Etella pele hosane.') ?></em></h1>
            <p class="hero-text"><?= t('A welcoming public school community where young people grow in knowledge, confidence and purpose.','Re sechaba sa sekolo se amohelang bohle, moo bacha ba holang tsebong, boitšepong le morerong oa bona.') ?></p>
            <div class="actions">
                <a class="button button-light" href="<?= h(page_href('admissions')) ?>"><?= t('Explore admissions','Ithute ka kamohelo') ?> <span>↗</span></a>
                <a class="text-link" href="<?= h(page_href('about')) ?>"><?= t('Discover our school','Tseba sekolo sa rona') ?></a>
            </div>
        </div>
        <div class="hero-art">
            <img class="school-hero-image" src="images/mohaladitwe-school.jpg" alt="<?= h(t('Entrance sign at Mohaladitwe Secondary School','Letšoao la monyako oa Sekolo se Phahameng sa Mohaladitwe')) ?>">
            <div class="hero-caption"><?= t('Mohaladitwe Secondary School','Sekolo se Phahameng sa Mohaladitwe') ?></div>
        </div>
    </div>
    <div class="hero-bottom">
        <div class="wrap hero-bottom-in">
            <span><?= t('EDUCATION OPENS EVERY DOOR','THUTO E BULA MENYAKO E MENGATA') ?></span>
            <span>01 / <?= t('SCHOOL COMMUNITY','SECHABA SA SEKOLO') ?></span>
        </div>
    </div>
</section>
<section class="quick-facts">
    <div class="wrap facts-grid">
        <div><strong>Grades 8–12</strong><span><?= t('Secondary education','Thuto ea sekolo se phahameng') ?></span></div>
        <div><strong><?= t('No-fee school','Sekolo se sa lefelloeng') ?></strong><span><?= t('Quintile 1 public school','Sekolo sa sechaba sa Quintile 1') ?></span></div>
        <div><strong>NSC</strong><span><?= t('National Senior Certificate','Setifikeiti sa Naha sa Marete') ?></span></div>
        <div><strong>QwaQwa</strong><span><?= t('Free State, South Africa','Free State, Afrika Borwa') ?></span></div>
    </div>
</section>
<section class="section">
    <div class="wrap welcome-grid">
        <div>
            <p class="eyebrow green"><?= t('WELCOME TO MOHALADITWE','RE A MOAMOHELA MOHALADITWE') ?></p>
            <h2><?= t('Room to grow.','Sebaka sa ho hola.') ?><br><em><?= t('Strength to succeed.','Matla a ho atleha.') ?></em></h2>
        </div>
        <div class="welcome-copy">
            <p><?= t('Mohaladitwe Secondary School serves learners and families in Makwane and the surrounding community. We believe every learner deserves the support, opportunity and encouragement to reach their potential.','Sekolo se Phahameng sa Mohaladitwe se sebeletsa baithuti le malapa a Makwane le sechaba se haufi. Re lumela hore moithuti e mong le e mong o tšoaneloa ke tšehetso, menyetla le khothatso hore a fihlele bokhoni ba hae.') ?></p>
            <a class="arrow-link" href="<?= h(page_href('about')) ?>"><?= t('More about our school','Tse ling ka sekolo sa rona') ?> <span>↗</span></a>
        </div>
    </div>
</section>
<section class="section tinted">
    <div class="wrap">
        <div class="section-head">
            <div>
                <p class="eyebrow green"><?= t('FROM OUR SCHOOL','HO TSOA SEKOLONG SA RONA') ?></p>
                <h2><?= t('Latest news','Litaba tsa morao-rao') ?></h2>
            </div>
            <a class="arrow-link" href="<?= h(page_href('news')) ?>"><?= t('All news','Litaba tsohle') ?> <span>↗</span></a>
        </div>
        <?php if ($announcements): ?>
        <div class="news-grid">
            <?php foreach ($announcements as $item): ?>
            <article class="news-card">
                <?php if (!empty($item['image'])): ?>
                <img src="<?= h($item['image']) ?>" alt="">
                <?php else: ?>
                <div class="news-placeholder"><span>MOHALADITWE<br><?= t('COMMUNITY','SECHABA') ?></span></div>
                <?php endif; ?>
                <div class="news-card-body">
                    <p class="eyebrow green"><?= h(date_label($item['created_at'] ?? '')) ?></p>
                    <h3><?= h(localized_item($item,'title')) ?></h3>
                    <p><?= h(localized_item($item,'content')) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <p><?= t('School updates and announcements will appear here.','Litaba le liphatlalatso tsa sekolo li tla hlaha mona.') ?></p>
            <a class="arrow-link" href="<?= h(page_href('news')) ?>"><?= t('See news and events','Sheba litaba le liketsahalo') ?> <span>↗</span></a>
        </div>
        <?php endif; ?>
    </div>
</section>
<section class="section">
    <div class="wrap split-callout">
        <div>
            <p class="eyebrow green"><?= t('YOUR NEXT CHAPTER','KHAOLO E LATELANG EA BOPHELO BA HAO') ?></p>
            <h2><?= t('Find your place','Fumana sebaka sa hao') ?><br><?= t('at Mohaladitwe.','ho Mohaladitwe.') ?></h2>
            <p><?= t('Get in touch with the school for information about joining our learning community.','Ikopanye le sekolo ho fumana leseli mabapi le ho ba karolo ea sechaba sa rona sa thuto.') ?></p>
            <a class="button button-dark" href="<?= h(page_href('admissions')) ?>"><?= t('Admissions information','Leseli la kamohelo') ?> <span>↗</span></a>
        </div>
        <div class="callout-note">
            <span class="note-mark">“</span>
            <p><?= t('Curiosity, hard work and care for one another can take us far.','Thahasello, ho sebetsa ka thata le ho tsotellana li ka re isa hole.') ?></p>
            <span>MOHALADITWE <?= t('SECONDARY SCHOOL','SEKOLO SE PHAHAMENG') ?></span>
        </div>
    </div>
</section>
<?php else: ?>
<section class="page-banner">
    <div class="wrap">
        <p class="eyebrow">MOHALADITWE <?= t('SECONDARY SCHOOL','SEKOLO SE PHAHAMENG') ?></p>
        <h1><?= h($titles[$page]) ?></h1>
        <p><?= t('Learning, opportunity and community in the heart of QwaQwa.','Thuto, menyetla le sechaba khubung ea QwaQwa.') ?></p>
    </div>
</section>
<section class="section page-content"><div class="wrap">
<?php if ($page==='about'): ?><div class="content-narrow"><p class="eyebrow green"><?= t('OUR SCHOOL','SEKOLO SA RONA') ?></p><h2><?= t('A community where learners can thrive.','Sechaba seo baithuti ba ka atlehang ho sona.') ?></h2><p><?= t('Mohaladitwe Secondary School is a public, no-fee secondary school serving Grades 8 to 12 in Makwane / Dikgakeng, Phuthaditjhaba, in the Free State. We are part of the Maluti-a-Phofung Local Municipality and the Thabo Mofutsanyana education district.','Sekolo se Phahameng sa Mohaladitwe ke sekolo sa sechaba se sa lefelloeng, se rutang limaraka tsa 8 ho isa ho 12 Makwane / Dikgakeng, Phuthaditjhaba, Free State. Sekolo sena se tlasa Masepala oa Lehae oa Maluti-a-Phofung le setereke sa thuto sa Thabo Mofutsanyana.') ?></p><p><?= t('Our school is committed to academic growth, community involvement and the development of confident, capable young people. Learners follow the curriculum leading to the National Senior Certificate (NSC).','Sekolo sa rona se ikemiselitse ho holisa tsebo, ho kenya letsoho sechabeng le ho thusa bacha ho ba le boitšepo le bokhoni. Baithuti ba latela kharikhulamo e ba lebisang Setifikeiting sa Naha sa Marete (NSC).') ?></p><div class="info-strip"><div><span><?= t('EMIS NUMBER','NOMORO EA EMIS') ?></span><strong>445105150</strong></div><div><span><?= t('SCHOOL TYPE','MOFUTA OA SEKOLO') ?></span><strong><?= t('Public · Quintile 1','Sa sechaba · Quintile 1') ?></strong></div><div><span><?= t('GRADES','LIMARAKA') ?></span><strong>8–12</strong></div></div></div>
<?php elseif ($page==='admissions'): ?><div class="content-narrow"><p class="eyebrow green"><?= t('JOIN OUR SCHOOL','EBA KAROLO EA SEKOLO SA RONA') ?></p><h2><?= t('Start your journey with us.','Qala leeto la hao le rona.') ?></h2><p><?= t('Mohaladitwe Secondary School welcomes enquiries from families seeking a public secondary school education for Grades 8–12. The school is a no-fee public school.','Sekolo se Phahameng sa Mohaladitwe se amohela lipotso tse tsoang malapeng a batlang thuto ea sekolo sa sechaba bakeng sa limaraka tsa 8–12. Sekolo sena ha se lefise tefo ea sekolo.') ?></p><div class="steps"><article><span>01</span><div><h3><?= t('Contact the school','Ikopanye le sekolo') ?></h3><p><?= t('Speak to the school office to ask about current application dates, available places and the admission process.','Bua le ofisi ea sekolo ho botsa ka matsatsi a hajoale a likopo, libaka tse teng le mokhoa oa ho amoheloa.') ?></p></div></article><article><span>02</span><div><h3><?= t('Prepare your documents','Lokisa litokomane tsa hao') ?></h3><p><?= t('Ask the office which documents are needed for your learner and grade. Requirements and timelines can change each year.','Botsa ofisi hore na ke litokomane life tse hlokahalang bakeng sa moithuti le sehlopha sa hae. Litlhoko le linako li ka fetoha selemo le selemo.') ?></p></div></article><article><span>03</span><div><h3><?= t('Visit the school','Etela sekolo') ?></h3><p><?= t('Bring your documents to the school office in Makwane / Dikgakeng, Phuthaditjhaba.','Tlisa litokomane tsa hao ofising ea sekolo Makwane / Dikgakeng, Phuthaditjhaba.') ?></p></div></article></div><a class="button button-dark" href="<?= h(page_href('contact')) ?>"><?= t('Contact the school','Ikopanye le sekolo') ?> <span>↗</span></a></div>
<?php elseif ($page==='results'): ?>
<?php
$passRates = [
    2021 => 95.0,
    2022 => 98.55,
    2023 => 100.0,
    2024 => 99.3,
    2025 => 96.8,
];
?>
<div class="content-narrow">
    <p class="eyebrow green">NATIONAL SENIOR CERTIFICATE (NSC)</p>
    <h2><?= t('Celebrating our 2025 matric class.','Re keteka sehlopha sa rona sa materiki sa 2025.') ?></h2>
    <p><?= t('Our school community celebrates the hard work of the learners, educators and families behind the 2025 NSC results.','Sechaba sa sekolo sa rona se keteka mosebetsi o boima oa baithuti, barupeli le malapa o hlahisitseng liphetho tsa NSC tsa 2025.') ?></p>
    <div class="result-card result-card-timeline">
        <div class="result-card-heading">
            <p class="eyebrow"><?= t('YEAR-BY-YEAR NSC RESULTS','LIPHETHO TSA NSC TSA SELEMO KA SELEMO') ?></p>
            <h3><?= t('Our Matric Journey','Leeto la Rona la Materiki') ?></h3>
            <div class="journey-rule" aria-hidden="true"></div>
        </div>

        <div class="timeline-track" role="list" aria-label="<?= h(t('Annual matric pass rates','Liphihlelo tsa selemo le selemo tsa materiki')) ?>">
            <?php foreach ($passRates as $year => $rate): ?>
            <?php
            $decimalPlaces = abs($rate - round($rate, 1)) < 0.0001 ? 1 : 2;
            ?>
            <article class="timeline-item<?= $year === 2025 ? ' timeline-item-current' : '' ?>" role="listitem">
                <span class="timeline-dot" aria-hidden="true"></span>
                <strong class="timeline-year"><?= $year ?></strong>
                <span class="timeline-rate"><?= number_format($rate, $decimalPlaces, '.', '') ?><small>%</small></span>
                <?php if ($year === 2025): ?>
                <p class="timeline-detail"><span><?= t('Latest result','Sephetho sa morao-rao') ?></span><b>181 <?= t('of','ho ba') ?> 187</b> <?= t('candidates passed','ba ngotseng ba atlehile') ?>.</p>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>

    <p class="source-note"><?= t('Figures supplied for the school website. Please contact the school to confirm further subject or learner-level information.','Lipalo li fanoe bakeng sa sebaka sa marang-rang sa sekolo. Ikopanye le sekolo ho netefatsa lintlha tse ling tsa lithuto kapa baithuti.') ?></p>
</div>
<?php elseif ($page==='news'): ?><div class="section-head"><div><p class="eyebrow green"><?= t('KEEP UP WITH SCHOOL LIFE','LULA U LATELA BOPHELO BA SEKOLO') ?></p><h2><?= t('News & events','Litaba le liketsahalo') ?></h2></div></div><?php if ($announcements): ?><div class="news-grid"><?php foreach ($announcements as $item): ?><article class="news-card"><?php if (!empty($item['image'])): ?><img src="<?= h($item['image']) ?>" alt=""><?php else: ?><div class="news-placeholder"><span>MOHALADITWE<br><?= t('COMMUNITY','SECHABA') ?></span></div><?php endif; ?><div class="news-card-body"><p class="eyebrow green"><?= h(date_label($item['created_at'] ?? '')) ?></p><h3><?= h(localized_item($item,'title')) ?></h3><p><?= nl2br(h(localized_item($item,'content'))) ?></p></div></article><?php endforeach; ?></div><?php else: ?><div class="empty-state"><p><?= t('There are no announcements yet. Please check back for school updates.','Ha ho liphatlalatso hajoale. Ka kopo khutla ho tla bona litaba tsa sekolo.') ?></p></div><?php endif; ?>
<?php elseif ($page==='gallery'): ?><div class="section-head"><div><p class="eyebrow green"><?= t('MOMENTS FROM OUR SCHOOL','METSOTSO E TSOANG SEKOLONG SA RONA') ?></p><h2><?= t('Our photo gallery','Pokello ea linepe tsa rona') ?></h2></div></div><?php if ($photos): ?><div class="gallery-grid"><?php foreach ($photos as $photo): ?><figure class="gallery-card"><img src="<?= h($photo['image'] ?? '') ?>" alt="<?= h(localized_item($photo,'caption') ?: t('Mohaladitwe school photo','Setšoantšo sa sekolo sa Mohaladitwe')) ?>"><figcaption><?= h(localized_item($photo,'caption')) ?></figcaption></figure><?php endforeach; ?></div><?php else: ?><div class="empty-state"><p><?= t('School photos will be shared here. Visit again soon.','Linepe tsa sekolo li tla behoa mona. Etela hape haufinyane.') ?></p></div><?php endif; ?>
<?php elseif ($page==='notices'): ?><div class="content-narrow"><p class="eyebrow green"><?= t('USEFUL DOCUMENTS','LITOKOMANE TSE THUSANG') ?></p><h2><?= t('Forms & notices','Liforomo le litsebiso') ?></h2><p><?= t('School forms and notices shared by the office will be listed here.','Liforomo le litsebiso tsa sekolo tse fanoeng ke ofisi li tla thathamisoa mona.') ?></p><?php if ($notices): ?><div class="notice-list"><?php foreach ($notices as $notice): ?><a class="notice-item" href="<?= h($notice['file'] ?? '#') ?>" target="_blank" rel="noopener"><span class="file-icon">↓</span><span><strong><?= h(localized_item($notice,'title')) ?></strong><small><?= h(date_label($notice['created_at'] ?? '')) ?></small></span><span class="download"><?= t('Download','Khoasolla') ?> ↗</span></a><?php endforeach; ?></div><?php else: ?><div class="empty-state"><p><?= t('No forms or notices are available yet.','Ha ho liforomo kapa litsebiso tse teng hajoale.') ?></p></div><?php endif; ?></div>
<?php elseif ($page==='contact'): ?><div class="contact-grid"><div><p class="eyebrow green"><?= t('WE’RE HERE TO HELP','RE MONA HO THUSA') ?></p><h2><?= t('Let’s get in touch.','A re buisaneng.') ?></h2><p><?= t('For admissions enquiries, school information or general assistance, please contact the school office.','Bakeng sa lipotso tsa kamohelo, leseli la sekolo kapa thuso e akaretsang, ikopanye le ofisi ea sekolo.') ?></p><div class="contact-links"><a href="tel:+27587136659"><span><?= t('PHONE','MOHALA') ?></span><strong>+27 58 713 6659</strong></a><a href="mailto:mohaladitwess@screamer.co.za"><span><?= t('EMAIL','IMEILI') ?></span><strong>mohaladitwess@screamer.co.za</strong></a></div><div class="hours"><span><?= t('OFFICE HOURS','LIHORA TSA OFISI') ?></span><p><?= t('Monday–Friday','Mantaha–Labohlano') ?>: 07:00–17:00<br><?= t('Saturday','Moqebelo') ?>: 08:00–13:00</p></div></div><div class="address-card"><span class="pin">⌖</span><p class="eyebrow"><?= t('VISIT THE SCHOOL','ETELA SEKOLO') ?></p><h3>Makwane / Dikgakeng</h3><p>Phuthaditjhaba<br><?= t('Free State, South Africa','Free State, Afrika Borwa') ?></p><div class="address-rule"></div><p class="postal">PO Box 5524<br>Phuthaditjhaba, 9866 / 9870</p><a href="https://www.google.com/maps/search/?api=1&query=Mohaladitwe+Secondary+School+Phuthaditjhaba" target="_blank" rel="noopener" class="arrow-link"><?= t('Get directions','Fumana tsela') ?> <span>↗</span></a></div></div>
<?php endif; ?>
</div></section>
<?php endif; ?>
</main>
<footer class="footer">
    <div class="wrap footer-top">
        <a class="brand brand-footer" href="<?= h(page_href('home')) ?>">
            <span class="crest">M</span>
            <span>
                <strong>Mohaladitwe</strong>
                <small><?= t('SECONDARY SCHOOL · QWAQWA','SEKOLO SE PHAHAMENG · QWAQWA') ?></small>
            </span>
        </a>
        <p><?= t('Learning today. Leading tomorrow.','Ithute kajeno. Etella pele hosane.') ?></p>
        <div class="footer-links">
            <a href="<?= h(page_href('contact')) ?>"><?= t('Contact','Ikopanye') ?></a>
            <a href="admin/login.php"><?= t('Staff login','Ho kena ha basebetsi') ?></a>
            <a href="portal/login.php"><?= t('Learner & parent portal','Portale ea baithuti le batsoali') ?></a>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>© <?= date('Y') ?> Mohaladitwe <?= t('Secondary School','Sekolo se Phahameng') ?></span>
        <span>Makwane · Phuthaditjhaba · Free State</span>
    </div>
</footer>
<script>
const menuButton=document.querySelector('.menu-button');
const nav=document.querySelector('.nav');
if(menuButton&&nav){
    menuButton.addEventListener('click',()=>{
        const open=menuButton.getAttribute('aria-expanded')==='true';
        menuButton.setAttribute('aria-expanded',String(!open));
        nav.classList.toggle('nav-open',!open);
    });
}
</script>
</body></html>
