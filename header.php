<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body> 
    <?php wp_body_open(); ?>
    <header class="header">
        <?php if (is_front_page()) : ?>
            <h1 class="logo">
                <a href="<?php echo home_url();?>">
                    <img src="<?php echo get_template_directory_uri() . '/img/header-logo.png'; ?>" alt="ロゴ画像">
                </a>
            </h1>
        <?php else : ?>
            <p class="logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo get_template_directory_uri() . '/img/header-logo.png'; ?>" alt="ロゴ画像">
                </a>
            </p>    
        <?php endif; ?>

        <ul class="menu-pc">
            <li><a href="<?php echo home_url( '/about/' ) ; ?>">農園について</a></li>
            <li><a href="<?php echo home_url( '/care/' ) ; ?>">こだわり</a></li>
            <li><a href="<?php echo home_url( '/items/' ) ; ?>">商品一覧</a></li>
            <li><a href="<?php echo home_url( '/contact/' ) ; ?>"><i class="fa-regular fa-envelope"></i> お問い合わせ</a></li>
        </ul>

        <div id="btn" class="hamburger__btn">
            <i class="fas fa-bars"></i>
        </div>
        <ul id="menu" class="menu-sp">
            <li><a href="<?php echo home_url( '/about/' ) ; ?>">農園について</a></li>
            <li><a href="<?php echo home_url( '/care/' ) ; ?>">こだわり</a></li>
            <li><a href="<?php echo home_url( '/items/' ) ; ?>">商品一覧</a></li>
            <li><a href="<?php echo home_url( '/contact/' ) ; ?>"><i class="fa-regular fa-envelope"></i> お問い合わせ</a></li>
        </ul>
        <div id="modal" class="modal-sp"></div>
    </header>