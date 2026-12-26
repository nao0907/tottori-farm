<?php get_header() ?>
<main>
    <section class="front-fv">
        <img src="<?=get_template_directory_uri(); ?>/img/main-visual.png" alt="メインビジュアル" class="pc-img">
        <img src="<?=get_template_directory_uri(); ?>/img/main-visual_sp.png" alt="メインビジュアル" class="sp-img">
        <h2>
            鳥取の恵みを、<br class="br-sp">家族の食卓へ。
        </h2>
    </section>
    <section class="front-about">
        <h2 class="front-common__title">とっとり農園について</h2>
        <ul class="front-about__list">
            <li class="front-about__item">
                <img src="<?=get_template_directory_uri(); ?>/img/about.png" alt="とっとり農園">
            </li>
            <li class="front-about__item">
                <h3>鳥取の自然とともに、心を込めたお米づくり。</h3>
                <p>鳥取県の豊かな自然に囲まれた環境で、お米づくりに取り組む「とっとり農園」。<br><br>
                    私たちは、毎日食べるお米だからこそ、ご家族みんなに安心しておいしく食べていただきたいと考えています。<br><br>
                    一粒一粒に思いを込め、丁寧に育てた鳥取のお米を、農園から皆さまの食卓へお届けします。</p>
            </li>
        </ul>
        <div class="front-common__btn">
            <a href="<?php echo home_url( '/about/' ) ; ?>">農園について詳しく見る<i class="fa-solid fa-play"></i></a>
        </div>
    </section>
    <section class="front-care">
        <h2 class="front-common__title">とっとり農園の <br class="br-sp"><span>3</span>つのこだわり</h2>
        <ul class="front-care__list">
            <li class="front-care__item">
                <div class="care-textbox">
                    <h3><span>01</span>　安心して食べられるお米づくり</h3>
                    <img src="<?=get_template_directory_uri(); ?>/img/kodawari-1.png" alt="特別栽培米へのこだわり" class="sp-img">
                    <div class="care-text">
                        <p class="care-sub-title">特別栽培米へのこだわり</p>
                        <p>農薬や化学肥料の使用を地域の一般的な栽培方法と比べて抑え、環境にも配慮したお米づくりに取り組んでいます。
                            毎日の食卓に、安心して食べられるお米をお届けします。</p>
                    </div>
                </div>
                <img src="<?=get_template_directory_uri(); ?>/img/kodawari-1.png" alt="特別栽培米へのこだわり" class="pc-img">
            </li>
            <li class="front-care__item">
                <img src="<?=get_template_directory_uri(); ?>/img/kodawari-2.png" alt="鳥取県オリジナル品種「星空舞」" class="pc-img">
                <div class="care-textbox">
                    <h3><span>02</span>　冷めてもおいしい、鳥取のお米</h3>
                    <img src="<?=get_template_directory_uri(); ?>/img/kodawari-2.png" alt="鳥取県オリジナル品種「星空舞」" class="sp-img">
                    <div class="care-text">
                        <p class="care-sub-title">鳥取県オリジナル品種「星空舞」</p>
                        <p>星空舞は、炊きたてはもちろん、冷めても粒感やおいしさを楽しめるお米です。
                            毎日の食卓だけでなく、お弁当やおにぎりにもおすすめです。</p>
                    </div>
                </div>
            </li>
            <li class="front-care__item">
                <div class="care-textbox">
                    <h3><span>03</span>　生産者の思いをそのまま食卓へ</h3>
                    <img src="<?=get_template_directory_uri(); ?>/img/kodawari-3.png" alt="農園から直接お届け" class="sp-img">
                    <div class="care-text">
                        <p class="care-sub-title">農園から直接お届け</p>
                        <p>とっとり農園で大切に育てたお米を、生産者から直接お届けします。
                            作り手の顔が見える安心感とともに、鳥取のおいしいお米を皆さまの食卓へお届けします。</p>
                    </div>
                </div>
                <img src="<?=get_template_directory_uri(); ?>/img/kodawari-3.png" alt="農園から直接お届け" class="pc-img">
            </li>
        </ul>
        <div class="front-common__btn">
            <a href="<?php echo home_url( '/care/' ) ; ?>">こだわりを詳しく見る<i class="fa-solid fa-play"></i></a>
        </div>
    </section>
    <section class="front-products">
        <div class="front-products__inner">
            <h2 class="front-common__title">商品紹介</h2>
            <?php
            // 取得条件を指定
            $args = array(
                'post_type'      => 'items',
                'posts_per_page' => 3,
            );
            
            // クエリを定義
            $the_query = new WP_Query($args);
            ?>
            
            <div class="front-products__container">
                <?php if ($the_query->have_posts()) : ?>
                    <?php while ($the_query->have_posts()) : ?>
                        <?php $the_query->the_post(); ?>
                        
                        <div class="front-products__item">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('full'); ?>
                            </a>
                            <h3><?php the_title(); ?></h3>
                            <p><?php the_field('item_comment'); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </div>
        <div class="front-common__btn">
            <a href="<?php echo home_url( '/items/' ) ; ?>">商品一覧ページはこちら<i class="fa-solid fa-play"></i></a>
        </div>
    </section>
    <section class="front-contact">
        <div class="front-contact__inner">
            <h2 class="front-common__title">お問い合わせ</h2>
            <p>とっとり農園のお米について、<br class="br-sp">気になることがございましたら<br>
                どうぞお気軽にご相談ください。</p>
            <div class="front-common__btn">
                <a href="<?php echo home_url( '/contact/' ) ; ?>">お問い合わせフォーム<i class="fa-solid fa-play"></i></a>
            </div>
        </div>
    </section>
    <section class="front-access">
        <div class="front-access__inner">
            <h2 class="front-common__title">アクセス</h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d25986.386924944796!2d134.1914121743164!3d35.49689990000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35558fea6605616f%3A0x956cb5f81809dd61!2z77yq77yh6bOl5Y-W44GE44Gq44Gw5pys5bqX5Za26L6y6YOoIOOBleOCk-ODleODrOODg-OCt-ODpeOBhOOBquOBsOebtOWjsuaJgA!5e0!3m2!1sja!2sjp!4v1798180352160!5m2!1sja!2sjp" 
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" class="access-map"></iframe>
            <p>〒680-0000　鳥取県鳥取市星空1丁目7</p>
        </div>
    </section>
</main>
<?php get_footer() ?>