<?php get_header(); ?>

<div class="page-parts__header">
    <img src="<?=get_template_directory_uri(); ?>/img/page-title.png" alt="とっとり農園">
    <div class="page-parts__header-title">
        <h1>商品詳細</h1>
    </div>
</div>
 
<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>

        <article class="item-detail">
            <div class="item-detail_inner">
                <?php the_post_thumbnail('full'); ?>
                <h2><?php the_title(); ?></h2>
                <?php the_field('item_comment'); ?>
                <?php the_content(); ?>
                <p class="item-price"><?php the_field('item_price'); ?></p>
                <div class="item-contents">
                    <?php the_field('item_area'); ?><br>
                    <?php the_field('item_year'); ?><br>
                    <?php the_field('item_type'); ?><br>
                    <?php the_field('item_amount'); ?><br>
                    <?php the_field('item_form'); ?><br>
                </div>
            </div>
            <div class="cart-btn">
                <a href="">カートに入れる<i class="fa-solid fa-cart-shopping"></i></a>
            </div>
        </article>
 
    <?php endwhile; ?>
<?php endif; ?>
 
<?php get_footer(); ?>