<?php get_header(); ?>

<div class="page-parts__header">
    <img src="<?=get_template_directory_uri(); ?>/img/page-title.png" alt="とっとり農園">
    <div class="page-parts__header-title">
        <h1><?php post_type_archive_title(); ?></h1>
    </div>
</div>

<article class="products__inner">
    <p>鳥取県オリジナル品種「星空舞」を、白米や玄米、ご贈答用のギフトセットなど、さまざまな形でご用意しました。<br>
        毎日の食卓から大切な方への贈り物まで、用途に合わせてお選びいただけます。</p>
     <?php
    // 商品カテゴリー
    $categories = [
        'hakumai' => [
            'title' => '白米',
            'image' => 'hakumai.png',
        ],
        'genmai' => [
            'title' => '玄米',
            'image' => 'genmai.png',
        ],
        'gift' => [
            'title' => 'ギフトセット',
            'image' => 'gift.png',
        ],
    ];

    // 現在のカスタム投稿タイプを取得
    $post_type = get_queried_object()->name;
    ?>

    <?php foreach ($categories as $slug => $category) : ?>

        <?php
        // カテゴリーごとに商品を取得
        $args = [
            'post_type'      => $post_type,
            'posts_per_page' => -1,
            'tax_query'      => [
                [
                    'taxonomy' => 'item_category',
                    'field'    => 'slug',
                    'terms'    => $slug,
                ],
            ],
        ];

        $products = new WP_Query($args);
        ?>

        <?php if ($products->have_posts()) : ?>
            <section class="products-category">
                <h2 class="products-category__title">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/<?php echo esc_attr($category['image']); ?>" alt="">
                    <?php echo esc_html($category['title']); ?>
                </h2>
                <div class="products__container">
                    <?php while ($products->have_posts()) : $products->the_post(); ?>
                        <section class="products__item">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('full'); ?>
                            </a>
                            <h3><?php the_title(); ?></h3>
                            <p><?php the_field('item_comment'); ?></p>
                            <p class="products-price">
                                <?php the_field('item_price'); ?>
                            </p>
                            <div class="item-btn">
                                <a href="<?php the_permalink(); ?>">
                                    商品詳細<i class="fa-solid fa-play"></i>
                                </a>
                            </div>
                        </section>
                    <?php endwhile; ?>
                </div>
            </section>

        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
</article>

<?php get_footer(); ?>