<?php get_header(); ?>

<main class="main lp-home" id="top">
    <section class="home-hero" aria-labelledby="hero-title">
        <?php
        $hero_images = array(
            array('src' => 'hero-slide-01.webp', 'alt' => '建設現場で図面を確認するスタッフ', 'width' => 1368, 'height' => 1536, 'sp' => array('src' => 'hero-slide-01-sp.webp', 'width' => 900, 'height' => 2160)),
            array('src' => 'hero-slide-02.webp', 'alt' => 'カフェのカウンターで接客するスタッフ', 'width' => 1368, 'height' => 1536, 'sp' => array('src' => 'hero-slide-02-sp.webp', 'width' => 900, 'height' => 2160)),
            array('src' => 'hero-slide-03.webp', 'alt' => 'OKAYAMA DREAM LAB.のエントランス', 'width' => 1400, 'height' => 1536, 'sp' => array('src' => 'hero-slide-03-sp.webp', 'width' => 900, 'height' => 2160)),
            array('src' => 'hero-slide-04.webp', 'alt' => '明かりが灯る夕暮れの住宅', 'width' => 1368, 'height' => 1536, 'sp' => array('src' => 'hero-slide-04-sp.webp', 'width' => 900, 'height' => 2160)),
            array('src' => 'hero-slide-05.webp', 'alt' => '山々と街並みに囲まれたサッカースタジアム', 'width' => 1129, 'height' => 1268, 'sp' => array('src' => 'hero-slide-05-sp.webp', 'width' => 640, 'height' => 1536)),
            array('src' => 'hero-slide-06.webp?ver=261218', 'alt' => '砕石プラントで稼働するホイールローダー', 'width' => 1368, 'height' => 1536, 'sp' => array('src' => 'hero-slide-06-sp.webp', 'width' => 900, 'height' => 2160)),
            array('src' => 'hero-slide-07.webp', 'alt' => '施設内で車いすの利用者に寄り添う介護スタッフ', 'width' => 883, 'height' => 991, 'sp' => array('src' => 'hero-slide-07-sp.webp', 'width' => 575, 'height' => 1380)),
        );
        ?>
        <div class="home-hero__photos">
            <div class="home-hero__track" id="hero-track" data-hero-speed="60">
                <?php foreach ($hero_images as $hero_index => $hero_image) : ?>
                    <div class="home-hero__photo">
                        <picture>
                            <source media="(max-width: 1080px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $hero_image['sp']['src']); ?>" width="<?php echo esc_attr($hero_image['sp']['width']); ?>" height="<?php echo esc_attr($hero_image['sp']['height']); ?>">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $hero_image['src']); ?>" width="<?php echo esc_attr($hero_image['width']); ?>" height="<?php echo esc_attr($hero_image['height']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>"<?php if ($hero_index === 0) : ?> fetchpriority="high"<?php endif; ?> decoding="async">
                        </picture>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="home-hero__copy js-reveal-group js-reveal-group--intro" data-motion-delay="0.3" data-motion-stagger="0.2">
            <h1 class="home-hero__title js-reveal" id="hero-title">人と街に夢を</h1>
            <p class="home-hero__lead js-reveal" lang="en">Dreams for people and cities</p>
        </div>
    </section>
    <section class="home-concept js-concept" aria-labelledby="concept-title">
        <div class="home-concept__stage js-concept-stage">
            <div class="home-concept__background js-parallax" aria-hidden="true">
                <picture>
                    <source media="(max-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/concept-background-sp.webp" width="900" height="2000">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/concept-background.webp" width="2560" height="2000" alt="" loading="lazy" decoding="async">
                </picture>
            </div>
            <div class="home-concept__content cnt js-reveal-group js-reveal-group--reading-order" data-motion-stagger="0.35">
                <h2 class="home-concept__title js-reveal js-concept-panel" data-concept-step="title" data-motion-delay="0.35" id="concept-title">
                    <span class="home-concept__vertical">岡山を、</span>
                    <span class="home-concept__vertical">もっとステキに。</span>
                </h2>
                <div class="home-concept__body js-concept-panel" data-concept-step="body">
                    <p class="home-concept__statement">
                        <span class="home-concept__vertical js-reveal">建物をつくる。</span>
                        <span class="home-concept__vertical js-reveal">道をつくる。</span>
                        <span class="home-concept__vertical js-reveal">暮らしをつくる。</span>
                        <span class="home-concept__vertical js-reveal">人を支える。</span>
                    </p>
                    <p class="home-concept__closing">
                        <span class="home-concept__vertical js-reveal">人と街のよりよい</span>
                        <span class="home-concept__vertical js-reveal">未来のために。</span>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="home-synergy" id="group-synergy" aria-labelledby="synergy-title">
        <img class="home-synergy__vector home-synergy__vector--yellow js-parallax" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-decoration-yellow.svg" width="498" height="465" alt="" aria-hidden="true" loading="lazy" decoding="async">
        <img class="home-synergy__vector home-synergy__vector--green js-parallax" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-decoration-green.svg" width="566" height="615" alt="" aria-hidden="true" loading="lazy" decoding="async">
        <img class="home-synergy__vector home-synergy__vector--blue js-parallax" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-decoration-blue.svg" width="498" height="465" alt="" aria-hidden="true" loading="lazy" decoding="async">
        <div class="home-synergy__inner cnt">
            <div class="home-synergy__header t-center js-reveal-group" data-motion-stagger="0.16">
                <p class="ttl-en home-synergy__title-en js-reveal" lang="en">GROUP SYNERGY</p>
                <h2 class="ttl-ja home-synergy__title-ja js-reveal" id="synergy-title">SATO GROUPの強み</h2>
            </div>
            <p class="home-synergy__lead js-reveal" data-motion-delay="0.15"><span><span class="i-bl"><span class="home-synergy__number">6</span>つの事業で、</span><wbr><span class="i-bl">岡山のこれからをつくる。</span></span></p>
            <div class="home-synergy__content">
                <div class="home-synergy__description">
                    <p>SATO GROUPは、<br>
                        「建設」「土木・インフラ」「資材・砕石」「住宅」<br>
                        「設備工事・技術」「福祉・地域づくり」の<br>
                        6つの領域を通じて、人々の暮らしと地域社会に<br>
                        関わるさまざまな事業を展開しています。</p>
                    <p>それぞれの分野の専門性を高めながら、<br>
                        その知識や技術、経験をグループの中でつなぐことで、<br>
                        より幅広い地域の課題やニーズに応えています。</p>
                    <p>人と街のよりよい未来のために、<br>
                        岡山のこれからに必要とされる可能性を、<br>
                        グループ全体で広げていきます。</p>
                </div>
                <figure class="home-synergy__figure" aria-label="SATO GROUPと6つの事業領域の関係図">
                    <div class="home-synergy__diagram">
                        <img class="home-synergy__hub" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-hub.svg" width="277" height="320" alt="" loading="lazy">
                        <img class="home-synergy__logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-logo.svg" width="143" height="120" alt="SATO GROUP" loading="lazy">
                        <ul class="home-synergy__domains js-reveal-group" data-motion-stagger="0.2" data-motion-start="80">
                            <li class="home-synergy__domain home-synergy__domain--construction js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-construction.svg" width="138" height="138" alt="" loading="lazy"><span>建設</span>
                            </li>
                            <li class="home-synergy__domain home-synergy__domain--infrastructure js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-infrastructure.svg" width="138" height="138" alt="" loading="lazy"><span>土木<br>インフラ</span>
                            </li>
                            <li class="home-synergy__domain home-synergy__domain--materials js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-materials.svg" width="138" height="138" alt="" loading="lazy"><span>資材<br>砕石</span>
                            </li>
                            <li class="home-synergy__domain home-synergy__domain--welfare js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-welfare.svg" width="138" height="138" alt="" loading="lazy"><span>福祉<br>地域づくり</span>
                            </li>
                            <li class="home-synergy__domain home-synergy__domain--equipment js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-equipment.svg" width="138" height="138" alt="" loading="lazy"><span>設備工事<br>技術</span>
                            </li>
                            <li class="home-synergy__domain home-synergy__domain--housing js-reveal">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/synergy-housing.svg" width="138" height="138" alt="" loading="lazy"><span>住宅</span>
                            </li>
                        </ul>
                    </div>
                </figure>
            </div>
        </div>
    </section>
    <section class="home-companies" id="group-companies" aria-labelledby="companies-title">
        <div class="home-companies__intro cnt t-center">
            <div class="home-companies__header js-reveal-group" data-motion-stagger="0.16">
                <p class="ttl-en home-companies__title-en js-reveal" lang="en">GROUP COMPANIES</p>
                <h2 class="ttl-ja home-companies__title-ja js-reveal" id="companies-title">グループ企業</h2>
            </div>
            <p class="home-companies__lead">サトウ・ホールディングス株式会社を持株会社として、<br>
                各社それぞれの分野で培ってきた専門性を活かしながら、<br>
                地域に根ざした事業を展開しています。</p>
        </div>
        <?php
        // 写真確定までは仮画像を流用します。各社の配列で個別に差し替えられます。
        $home_company_placeholder_gallery = array(
            'worker' => array('src' => 'company-worker.webp', 'width' => 460, 'height' => 560, 'alt' => '現場で働くスタッフの仮画像'),
            'site' => array('src' => 'company-site.webp', 'width' => 560, 'height' => 560, 'alt' => '施設の仮画像'),
            'meeting' => array('src' => 'company-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => '打ち合わせの仮画像'),
        );
        $home_companies = array(
            array(
                'id' => 'company-holdings',
                'name' => 'サトウ・ホールディングス株式会社',
                'main_image' => array('src' => 'company-holdings-main.webp', 'width' => 653, 'height' => 735, 'alt' => 'サトウ・ホールディングス株式会社の本社外観'),
                'main_image_sp' => array('src' => 'company-holdings-main-sp.webp', 'width' => 980, 'height' => 735),
                'main_image_tablet' => array('src' => 'company-holdings-main-tablet.webp', 'width' => 1102, 'height' => 619),
                'gallery' => array(
                    'worker' => array('src' => 'company-holdings-worker.webp', 'width' => 460, 'height' => 560, 'alt' => '資料を使った打ち合わせ'),
                    'site' => array('src' => 'company-holdings-site.webp', 'width' => 560, 'height' => 560, 'alt' => 'パソコンで業務に取り組むスタッフ'),
                    'meeting' => array('src' => 'company-holdings-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => 'タブレットを用いた経営データの確認'),
                ),
                'heading' => 'グループのつながりを支え、<wbr>次の成長へ。',
                'paragraphs' => array(
                    'SATO GROUPの持株会社として、グループ各社の経営支援や経営基盤の強化を担っています。それぞれの会社が持つ専門性や強みを活かしながら、事業の枠を越えた連携を促し、グループ全体の持続的な成長と新たな価値の創出を目指します。',
                ),
                'representative_title' => '代表取締役',
                'representative' => '佐藤 宣義',
                'postal_code' => '709-4316',
                'address' => '岡山県勝田郡勝央町勝間田225番地27',
                'business' => '経営支援、グループ経営・事業連携の推進、不動産管理',
            ),
            array(
                'id' => 'company-sato',
                'name' => '佐藤建設株式会社',
                'main_image' => array('src' => 'company-sato-main.webp', 'width' => 1368, 'height' => 1536, 'alt' => '佐藤建設株式会社の紹介用仮画像'),
                'main_image_sp' => array('src' => 'company-sato-main-sp.webp', 'width' => 1600, 'height' => 1200),
                'main_image_tablet' => array('src' => 'company-sato-main-tablet.webp', 'width' => 2160, 'height' => 1215),
                'gallery' => array(
                    'worker' => array('src' => 'company-worker.webp', 'width' => 460, 'height' => 560, 'alt' => '現場で働くスタッフ'),
                    'site' => array('src' => 'company-site.webp', 'width' => 560, 'height' => 560, 'alt' => '施設の全景'),
                    'meeting' => array('src' => 'company-sato-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => 'カフェで接客するスタッフ'),
                ),
                'heading' => '建設から、<wbr>その先の街づくりまで。',
                'paragraphs' => array(
                    '創業以来、岡山に根ざし、建築・土木を中心に地域の街づくりに携わってきたSATO GROUPの中核企業です。',
                    '公共施設や商業施設、医療・福祉施設などの建築、道路や河川をはじめとする土木工事に加え、住宅、設計デザイン、不動産など、暮らしに関わる幅広い領域の事業を展開。',
                    '近年では、カフェや人が集う場の企画・運営など、建物をつくるだけではない新しい街の価値づくりにも取り組んでいます。地域で暮らす人の声に向き合いながら、岡山のこれからに必要な場所や仕組みをつくり続けています。',
                ),
                'representative_title' => '代表取締役',
                'representative' => '佐藤 公泰',
                'postal_code' => '709-4316',
                'address' => '岡山県勝田郡勝央町勝間田225番地の5',
                'business' => '建築工事、土木工事、住宅、舗装工事、不動産、一級建築士設計事務所、飲食事業 ほか',
                'capital' => '7,000',
                'url' => 'https://satoukensetsu.co.jp/',
            ),
            array(
                'id' => 'company-saiseki',
                'address_label' => '工場',
                'name' => '株式会社佐藤砕石',
                'main_image' => array('src' => 'company-saiseki-main.webp?ver=261218-2', 'width' => 1366, 'height' => 1536, 'alt' => '砕石プラントで稼働するホイールローダー'),
                'main_image_sp' => array('src' => 'company-saiseki-main-sp.webp?ver=261218-2', 'width' => 1600, 'height' => 1200),
                'main_image_tablet' => array('src' => 'company-saiseki-main-tablet.webp?ver=261218-2', 'width' => 2160, 'height' => 1215),
                'gallery' => array(
                    'worker' => array('src' => 'company-saiseki-staff.webp', 'width' => 460, 'height' => 560, 'alt' => '砕石の前でヘルメットを着用する佐藤砕石のスタッフ'),
                    'site' => array('src' => 'company-saiseki-machinery.webp', 'width' => 560, 'height' => 560, 'alt' => '砕石場に並ぶ重機'),
                    'meeting' => array('src' => 'company-saiseki-plant.webp?ver=261218-2', 'width' => 600, 'height' => 400, 'alt' => '砕石場のベルトコンベヤーと砕石の山'),
                ),
                // 原稿確定までは佐藤建設の情報を仮原稿として使用します。
                'heading' => '街づくりに欠かせない資源を、<wbr>安定して届ける。',
                'paragraphs' => array(
                    '道路や橋梁、建物など、社会インフラをつくるうえで欠かすことのできない砕石製品の製造・販売を行っています。',
                    '自然の恵みである岩石を用途に応じて加工し、高品質な建設資材として安定供給するとともに、再生材の製造や建設発生土・産業廃棄物の受け入れにも対応。環境保全や安全性に配慮しながら、資源を有効に活用し、街づくりの足元を支えています。',
                ),
                'representative_title' => '代表取締役',
                'representative' => '佐藤 宣義',
                'postal_code' => '709-4334',
                'address' => '岡山県勝田郡勝央町平932番地',
                'business' => '砕石製造販売、再生材製造販売、建設発生土処分、産業廃棄物中間処分、産業廃棄物収集運搬',
                'capital' => '1,000',
                'url' => 'https://satousaiseki.jp/',
            ),
            array(
                'id' => 'company-saiseki-sales',
                'name' => '佐藤砕石販売株式会社',
                'main_image' => array('src' => 'company-saiseki-sales-main.webp', 'width' => 656, 'height' => 738, 'alt' => '佐藤砕石販売株式会社の重機を運搬するトラック'),
                'main_image_sp' => array('src' => 'company-saiseki-sales-main-sp.webp', 'width' => 1080, 'height' => 810),
                'main_image_tablet' => array('src' => 'company-saiseki-sales-main-tablet.webp', 'width' => 1114, 'height' => 627),
                // 'gallery' => $home_company_placeholder_gallery,
                // 原稿確定までは佐藤建設の情報を仮原稿として使用します。
                'heading' => '資源を届け、<wbr>循環する街づくりを支える。',
                'paragraphs' => array(
                    '佐藤砕石で製造された石材の販売・運搬をはじめ、重機・建設機械の運搬（回送）などを担っています。',
                    '特に再生砕石の取り扱いに力を入れ、限りある資源を有効に活用することで、循環型社会の形成に貢献。資材の供給という立場から、地域の街づくりと持続可能な社会を支えています。 ',
                ),
                'representative_title' => '代表取締役',
                'representative' => '水嶋 哲也',
                'postal_code' => '707-0004',
                'address' => '岡山県美作市入田247番地1',
                'business' => '石材・再生砕石等の販売・運搬、重機・建設機械の運搬（回送）',
            ),
            array(
                'id' => 'company-takei',
                'name' => '株式会社タケイ',
                'main_image' => array('src' => 'company-takei-main.webp', 'width' => 1366, 'height' => 1536, 'alt' => '株式会社タケイの外観'),
                'main_image_sp' => array('src' => 'company-takei-main-sp.webp', 'width' => 1600, 'height' => 1200),
                'main_image_tablet' => array('src' => 'company-takei-main-tablet.webp', 'width' => 1792, 'height' => 1008),
                'gallery' => array(
                    'worker' => array('src' => 'company-takei-worker.webp', 'width' => 460, 'height' => 560, 'alt' => '住宅のリビング'),
                    'site' => array('src' => 'company-takei-site.webp', 'width' => 560, 'height' => 560, 'alt' => '施工した施設の全景'),
                    'meeting' => array('src' => 'company-takei-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => '施工した住宅の外観'),
                ),
                // 原稿確定までは佐藤建設の情報を仮原稿として使用します。
                'heading' => '安心できる住環境を、<wbr>これからの暮らしへ。',
                'paragraphs' => array(
                    '1984年の創業以来、岡山県を中心に総合建設業として歩んできた株式会社タケイ。公共施設をはじめとする建築工事から、住宅の新築・リフォームまで幅広く手がけています。',
                    '住宅事業では、高気密・高断熱などの性能と自然素材を活かした住まいづくりを通じて、家族が安心して健やかに暮らせる住環境を提案。地域に根ざした建築会社として、建物と暮らしの両面から、人々の毎日を支えています。',
                ),
                'representative_title' => '代表取締役',
                'representative' => '佐藤 公泰',
                'postal_code' => '700-0954',
                'address' => '岡山市南区米倉123番地7',
                'business' => '総合建設業',
                'capital' => '6,000',
                'url' => 'https://k-takei.co.jp/',
            ),
            array(
                'id' => 'company-sanei',
                'name' => '三栄工業株式会社',
                'main_image' => array('src' => 'company-sanei-main.webp', 'width' => 1366, 'height' => 1536, 'alt' => '三栄工業株式会社の外観'),
                'main_image_sp' => array('src' => 'company-sanei-main-sp.webp', 'width' => 1600, 'height' => 1200),
                'main_image_tablet' => array('src' => 'company-sanei-main-tablet.webp', 'width' => 2160, 'height' => 1215),
                'gallery' => array(
                    'worker' => array('src' => 'company-sanei-signboard.webp', 'width' => 460, 'height' => 560, 'alt' => '三栄工業株式会社の看板'),
                    'site' => array('src' => 'company-sanei-site.webp', 'width' => 560, 'height' => 560, 'alt' => '三栄工業株式会社のオフィス'),
                    'meeting' => array('src' => 'company-sanei-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => '設備工事に取り組むスタッフ'),
                ),
                // 原稿確定までは佐藤建設の情報を仮原稿として使用します。
                'heading' => '建物の快適さと安心を、<wbr>見えないところから支える。',
                'paragraphs' => array(
                    '岡山県南部を中心に、空調設備、給排水衛生設備、消防設備など、建物に欠かせない各種設備工事を手がけています。',
                    '人が快適に過ごすための空気や水、安全を守る設備など、完成後には見えにくい部分にこそ、長年培ってきた専門技術を発揮。新築工事だけでなく、修繕や改修にも対応し、建物を長く安心して使い続けるための環境づくりを支えています。',
                ),
                'representative_title' => '代表取締役',
                'representative' => '藤原 由祥',
                'postal_code' => '701-0203',
                'address' => '岡山市南区古新田412番地1',
                'business' => '給排水衛生設備工事、工場・プラント配管工事、機械器具設置工事、水道工事、空調設備工事、給湯・ガス設備工事、消火設備工事 ほか',
                'capital' => '2,100',
                'url' => 'https://sanei.in/',
            ),
            array(
                'id' => 'company-fuyoukai',
                'name' => '社会福祉法人藤暢会',
                'name_label' => '法人名',
                'address_label' => '所在地',
                'main_image' => array('src' => 'company-fuyoukai-main.webp', 'width' => 683, 'height' => 768, 'alt' => '社会福祉法人藤暢会の特別養護老人ホームあかりの外観'),
                'main_image_sp' => array('src' => 'company-fuyoukai-main-sp.webp', 'width' => 1400, 'height' => 1050),
                'main_image_tablet' => array('src' => 'company-fuyoukai-main-tablet.webp', 'width' => 1400, 'height' => 788),
                'gallery' => array(
                    'worker' => array('src' => 'company-fuyoukai-worker.webp', 'width' => 460, 'height' => 560, 'alt' => '施設内で利用者に寄り添う介護スタッフ'),
                    'site' => array('src' => 'company-fuyoukai-site.webp', 'width' => 560, 'height' => 560, 'alt' => '特別養護老人ホームあかりでの演奏会の様子'),
                    'meeting' => array('src' => 'company-fuyoukai-meeting.webp', 'width' => 600, 'height' => 400, 'alt' => '保育施設で子どもたちを見守るスタッフ'),
                ),
                // 原稿確定までは佐藤建設の情報を仮原稿として使用します。
                'heading' => '地域に寄り添い、<wbr>人の暮らしを支える。',
                'paragraphs' => array(
                    '岡山県勝央町を拠点に、特別養護老人ホーム「あかり」や短期入所生活介護を運営するほか、診療所や保育施設の受託運営など、福祉・医療・保育に関わる事業を展開しています。',
                    '一人ひとりの意思や暮らしを大切にしながら、地域や家庭とのつながりを重視した支援を実践。子どもから高齢者まで、地域で暮らす人が安心して生活できる環境づくりを通じて、SATO GROUPの「人を支える」領域を担っています。',
                ),
                'representative_title' => '',
                'representative' => '佐藤 宣義',
                'postal_code' => '709-4313',
                'address' => '岡山県勝田郡勝央町小矢田653番地1',
                'business' => '特別養護老人ホーム、短期入所生活介護、クリニック、保育施設等の運営',
                'url' => 'https://fuyoukai.bsj.jp/',
            ),
        );
        ?>
        <ul class="home-companies__list">
            <?php foreach ($home_companies as $home_company) : ?>
                <li class="home-companies__item">
                    <article class="home-companies__article" id="<?php echo esc_attr($home_company['id']); ?>" aria-labelledby="<?php echo esc_attr($home_company['id'] . '-title'); ?>">
                        <div class="home-companies__main-image js-reveal js-reveal--image">
                            <picture>
                                <source media="(max-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $home_company['main_image_sp']['src']); ?>" width="<?php echo esc_attr($home_company['main_image_sp']['width']); ?>" height="<?php echo esc_attr($home_company['main_image_sp']['height']); ?>">
                                <source media="(max-width: 1080px)" srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $home_company['main_image_tablet']['src']); ?>" width="<?php echo esc_attr($home_company['main_image_tablet']['width']); ?>" height="<?php echo esc_attr($home_company['main_image_tablet']['height']); ?>">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $home_company['main_image']['src']); ?>" width="<?php echo esc_attr($home_company['main_image']['width']); ?>" height="<?php echo esc_attr($home_company['main_image']['height']); ?>" alt="<?php echo esc_attr($home_company['main_image']['alt']); ?>" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="home-companies__details">
                            <div class="home-companies__profile">
                                <h3 class="home-companies__name" id="<?php echo esc_attr($home_company['id'] . '-title'); ?>"><?php echo esc_html($home_company['name']); ?></h3>
                                <?php if (!empty($home_company['heading']) || !empty($home_company['paragraphs'])) : ?>
                                    <div class="home-companies__summary">
                                        <?php if (!empty($home_company['heading'])) : ?>
                                            <h4 class="home-companies__summary-heading"><?php echo wp_kses($home_company['heading'], array('wbr' => array())); ?></h4>
                                        <?php endif; ?>
                                        <?php if (!empty($home_company['paragraphs'])) : ?>
                                            <div class="home-companies__summary-text">
                                                <?php foreach ($home_company['paragraphs'] as $home_company_paragraph) : ?>
                                                    <p><?php echo esc_html($home_company_paragraph); ?></p>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <dl class="home-companies__overview">
                                    <div class="home-companies__overview-row">
                                        <dt><?php echo esc_html($home_company['name_label'] ?? '商号'); ?></dt>
                                        <dd><?php echo esc_html($home_company['name']); ?></dd>
                                    </div>
                                    <?php if (!empty($home_company['representative'])) : ?>
                                        <div class="home-companies__overview-row">
                                            <dt>代表者</dt>
                                            <dd class="home-companies__representative">
                                                <?php if (!empty($home_company['representative_title'])) : ?>
                                                    <span><?php echo esc_html($home_company['representative_title']); ?></span>
                                                <?php endif; ?>
                                                <span><?php echo esc_html($home_company['representative']); ?></span>
                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($home_company['address'])) : ?>
                                        <div class="home-companies__overview-row">
                                            <dt><?php echo esc_html($home_company['address_label'] ?? '本社'); ?></dt>
                                            <dd><?php if (!empty($home_company['postal_code'])) : ?>〒<span class="home-companies__latin"><?php echo esc_html($home_company['postal_code']); ?></span> <?php endif; ?><?php echo esc_html($home_company['address']); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($home_company['business'])) : ?>
                                        <div class="home-companies__overview-row">
                                            <dt>事業内容</dt>
                                            <dd><?php echo esc_html($home_company['business']); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($home_company['capital'])) : ?>
                                        <div class="home-companies__overview-row">
                                            <dt>資本金</dt>
                                            <dd><span class="home-companies__latin"><?php echo esc_html($home_company['capital']); ?></span>万円</dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($home_company['url'])) : ?>
                                        <div class="home-companies__overview-row home-companies__latin">
                                            <dt lang="en">HP</dt>
                                            <dd>
                                                <a class="home-companies__website" href="<?php echo esc_url($home_company['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($home_company['name'] . 'の公式サイト（別タブで開く）'); ?>">
                                                    <span><?php echo esc_html($home_company['url']); ?></span>
                                                    <span class="external-icon" aria-hidden="true"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer-external-link.svg" width="18" height="15" alt=""></span>
                                                </a>
                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            </div>
                            <?php if (!empty($home_company['gallery'])) : ?>
                            <ul class="home-companies__gallery js-reveal-group" data-motion-stagger="0.14" aria-label="<?php echo esc_attr($home_company['name'] . 'の写真'); ?>">
                                <?php foreach ($home_company['gallery'] as $home_company_image_position => $home_company_image) : ?>
                                    <li class="js-reveal js-reveal--image home-companies__gallery-image home-companies__gallery-image--<?php echo esc_attr($home_company_image_position); ?>">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $home_company_image['src']); ?>" width="<?php echo esc_attr($home_company_image['width']); ?>" height="<?php echo esc_attr($home_company_image['height']); ?>" alt="<?php echo esc_attr($home_company_image['alt']); ?>" loading="lazy" decoding="async">
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="home-recruit" id="recruit" aria-labelledby="recruit-title">
        <div class="home-recruit__inner cnt">
            <div class="home-recruit__card">
                <p class="home-recruit__decoration" lang="en" aria-hidden="true">RECRUIT</p>
                <div class="home-recruit__copy js-reveal-group" data-motion-stagger="0.18">
                    <div class="home-recruit__message js-reveal">
                        <h2 class="home-recruit__title" id="recruit-title">岡山のこれからを、<br>一緒につくりませんか</h2>
                        <p class="home-recruit__description">佐藤建設の採用情報はこちらからご覧いただけます。</p>
                    </div>
                    <a class="home-recruit__link" href="<?php echo esc_url('https://satoukensetsu-recruit.jp/'); ?>" target="_blank" rel="noopener noreferrer" aria-label="佐藤建設の採用サイト（別タブで開く）">
                        <span>採用サイトはこちら</span>
                        <span class="home-recruit__link-icon" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="home-recruit__photo js-reveal js-reveal--image" data-motion-delay="0.15">
                    <picture>
                        <source media="(max-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/recruit-staff-sp.webp" width="1400" height="900">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/recruit-staff.webp" width="640" height="680" alt="ヘルメットを着用し現場で働くスタッフ" loading="lazy" decoding="async">
                    </picture>
                </div>
            </div>
        </div>
        <p class="home-recruit__tagline" lang="en" aria-hidden="true">
            <span class="home-recruit__tagline-text">BUILD OKAYAMA'S FUTURE TOGETHER</span>
            <span class="home-recruit__tagline-text">BUILD OKAYAMA'S FUTURE TOGETHER</span>
        </p>
    </section>
</main>

<?php get_footer(); ?>
