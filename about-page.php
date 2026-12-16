<?php
/*
Template Name: 農園について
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
    
    <article class="about">
        <section class="about-1">
            <h2>鳥取の自然とともに、お米を育てる農園</h2>
            <div>
                <p>とっとり農園は、鳥取県の豊かな自然に囲まれた地域で、お米づくりを行う農園です。<br class="br-sp">
                    四季折々の風景が広がるこの地で、自然の恵みを受けながら、日々お米と向き合っています。<br class="br-sp">
                    地域に根ざした農園として、鳥取で育ったお米のおいしさを多くの方に知っていただきたい。
                    そして、ご家族の毎日の食卓に届けたい。そんな思いを大切にしています。</p>
                <img src="<?=get_template_directory_uri(); ?>/img/logo.svg" alt="とっとり農園のロゴ">
            </div>
        </section>
        <section class="about-2">
            <h2>毎日の食卓に寄り添うお米を届けたい</h2>
            <p>お米は、毎日の食事に欠かせない身近な存在です。<br>
                だからこそ、私たちはお米を育てることだけでなく、それを食べてくださる方のことも大切にしています。<br>
                おいしいごはんを囲む家族の時間に、とっとり農園のお米が寄り添えるように。
                これからも、皆さまに喜んでいただけるお米を届けていきます。</p>
        </section>
        <section class="about-3">
            <h2>農園概要</h2>
            <img src="<?=get_template_directory_uri(); ?>/img/tottori-farm.svg" alt="農園概要">
        </section>
    </article>

    <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>