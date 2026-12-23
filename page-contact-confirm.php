<?php get_header(); ?>
<main class="main contact-page">
    <section class="u-page__header" aria-labelledby="contact-confirm-title">
        <div class="cnt">
            <div class="u-page__header-inner js-reveal-group js-reveal-group--intro" data-motion-delay="0.2" data-motion-stagger="0.16">
                <p class="ttl-en js-reveal" lang="en">CONFIRM</p>
                <h1 class="ttl-ja js-reveal" id="contact-confirm-title">お問い合わせ内容確認</h1>
            </div>
        </div>
    </section>
    <section class="contact-form">
        <div class="cnt">
            <div class="contact-form__text">
                <p>こちらの内容でお間違いありませんか？<br>お間違いなければ下記の送信ボタンを<br class="sp-br">押してください。</p>
            </div>
            <div class="contact-form__wrap"><?php echo do_shortcode('[contact-form-7 id="9ed0724" title="お問い合わせ（確認画面）"]') ?></div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
