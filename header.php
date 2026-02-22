<?php
/**
 * The Header for AstraJSON
 */
$data = get_astra_data();
$site_info = $data['site_info'];
$nav = $data['navigation'];
?>
<!DOCTYPE html>
<html <?php if (function_exists('language_attributes'))
    language_attributes(); ?>>
<head>
    <meta charset="<?php echo function_exists('bloginfo') ? get_bloginfo('charset') : 'UTF-8'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_info['title']; ?> | <?php echo $site_info['description']; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo function_exists('get_stylesheet_uri') ? get_stylesheet_uri() : 'style.css'; ?>">
    <?php if (function_exists('wp_head'))
    wp_head(); ?>
</head>
<body <?php if (function_exists('body_class'))
    body_class(); ?>>
    <header>
        <div class="container">
            <nav>
                <a href="<?php echo function_exists('home_url') ? home_url() : '#'; ?>" class="logo">
                    <?php echo $site_info['title']; ?>
                </a>
                
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <ul class="nav-links">
                    <?php foreach ($nav as $item): ?>
                        <li><a href="<?php echo $item['url']; ?>"><?php echo $item['label']; ?></a></li>
                    <?php
endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>
