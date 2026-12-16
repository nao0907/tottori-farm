    <footer class="footer">
        <div class="footer-menu">
            <a href="<?php echo home_url();?>" class="footer-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/img/footer-logo.png" alt="ロゴ画像" class="pc-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/footer-logo_sp.png" alt="ロゴ画像" class="sp-img">
            </a>
            <ul class="footer-menu-list">
                <li><a href="<?php echo home_url( '/about/' ) ; ?>">農園について</a></li>
                <li><a href="<?php echo home_url( '/care/' ) ; ?>">こだわり</a></li>
                <li><a href="<?php echo home_url( '/items/' ) ; ?>">商品一覧</a></li>
                <li><a href="<?php echo home_url( '/contact/' ) ; ?>"><i class="fa-regular fa-envelope"></i> お問い合わせ</a></li>
            </ul>
        </div>
        <p class="copyright">©︎ 2026 とっとり農園</p>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>