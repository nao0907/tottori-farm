<?php
/*
Template Name: こだわり
*/
?>

<?php get_header(); ?>

<main>
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
    ?>
    <!-- 記事ヘッダー -->
    <div class="page-parts__header">
        <!-- 画像 -->
        <?php the_post_thumbnail('full'); ?>
        <!-- タイトル -->
        <div class="page-parts__header-title">
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
    
    <article class="care">
        <p>毎日の食卓に並ぶお米だからこそ、おいしさだけでなく、安心して食べられることや、生産者の思いも大切にしたい。<br>
            とっとり農園が大切にしている3つのこだわりをご紹介します。</p>
        <section class="care-contents">
            <h2><span>01</span>　安心して食べられるお米づくり</h2>
            <div class="care-contents-text">
                <h3>特別栽培米へのこだわり</h3>
                <p>毎日食べるお米だからこそ、どのように育てられているのかを大切にしたいと考えています。<br>
                    とっとり農園では、農薬や化学肥料の使用量を地域の一般的な栽培方法と比べて抑えた「特別栽培米」に取り組んでいます。<br>
                    農薬や化学肥料の使用を必要以上に増やさず、稲の生育状況を確認しながら、丁寧にお米を育てています。<br>
                    自然環境への負担にも配慮しながら、ご家族皆さまに安心して召し上がっていただけるお米を目指しています。
                </p>
            </div>
            <div class="care-img">
                <img src="<?=get_template_directory_uri(); ?>/img/01.png" alt="特別栽培米へのこだわり">
            </div>
        </section>
        <section class="care-contents">
            <h2><span>02</span>　冷めてもおいしい、鳥取のお米</h2>
            <div class="care-contents-text">
                <h3>鳥取県オリジナル品種「星空舞」</h3>
                <p>とっとり農園で大切に育てているのは、鳥取県オリジナル品種の「星空舞」です。<br>
                    星空舞は、炊きたてのおいしさはもちろん、冷めても粒感が損なわれにくいことが特徴のお米です。<br>
                    お茶碗によそって食べる普段のごはんだけでなく、お弁当やおにぎりなど、さまざまな食べ方でお楽しみいただけます。<br>
                    毎日の食卓に、鳥取生まれのお米のおいしさをお届けします。
                </p>
            </div>
            <div class="care-img">
                <img src="<?=get_template_directory_uri(); ?>/img/02.png" alt="おすすめの食べ方">
            </div>
        </section>
        <section class="care-contents">
            <h2><span>03</span>　生産者の思いをそのまま食卓へ</h2>
            <div class="care-contents-text">
                <h3>農園から直接お届け</h3>
                <p>とっとり農園では、農園で育てたお米を生産者から直接お客様のもとへお届けしています。<br>
                    生産者が大切に育てたお米を、農園から直接お届けすることで、作り手の思いも一緒に届けたいと考えています。<br>
                    また、農園が直接お客様とつながることで、お米について気になることやご質問にも丁寧にお答えできる関係を大切にしています。<br>
                    鳥取で育ったお米を、安心してお買い求めいただけるよう、一つひとつ心を込めてお届けします。
                </p>
            </div>
            <div class="care-img">
                <img src="<?=get_template_directory_uri(); ?>/img/03.png" alt="お米が食卓に届くまで">
            </div>
        </section>
        <p class="care-guide">とっとり農園のお米を、ぜひ<br class="br-sp">ご賞味ください。</p>
        <div class="care-btn">
            <a href="<?php echo home_url( '/items/' ) ; ?>">商品一覧ページはこちら<i class="fa-solid fa-play"></i></a>
        </div>
    </article>

    <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>