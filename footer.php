<?php
/**
 * The Footer for AstraJSON
 */
$data = get_astra_data();
$footer = $data['footer'];
?>
    <footer>
        <div class="container">
            <p><?php echo $footer['copyright']; ?></p>
            <ul class="footer-links">
                <?php foreach ($footer['links'] as $link): ?>
                    <li><a href="<?php echo $link['url']; ?>"><?php echo $link['label']; ?></a></li>
                <?php
endforeach; ?>
            </ul>
        </div>
    </footer>

    <script src="<?php echo function_exists('get_template_directory_uri') ? get_template_directory_uri() . '/assets/script.js' : 'assets/script.js'; ?>"></script>
    <?php if (function_exists('wp_footer'))
    wp_footer(); ?>
</body>
</html>
