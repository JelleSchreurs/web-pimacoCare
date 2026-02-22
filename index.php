<?php
/**
 * The main template file
 */
require_once get_template_directory() . '/inc/data-loader.php';
get_header();

$data = get_astra_data();
$hero = $data['hero'];
$features = $data['features'];
?>

<main>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1><?php echo $hero['title']; ?></h1>
            <p><?php echo $hero['subtitle']; ?></p>
            <a href="<?php echo $hero['cta_url']; ?>" class="btn"><?php echo $hero['cta_text']; ?></a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="container">
        <div class="section-title">
            <h2>Onze Diensten</h2>
        </div>
        <div class="features">
            <?php foreach ($features as $feature): ?>
                <div class="feature-card">
                    <span class="icon"><?php echo $feature['icon']; ?></span>
                    <h3><?php echo $feature['title']; ?></h3>
                    <p><?php echo $feature['text']; ?></p>
                </div>
            <?php
endforeach; ?>
        </div>
    </section>

    <!-- Info Section -->
    <?php $contact = $data['contact_info']; ?>
    <section id="contact" class="info-section">
        <div class="container">
            <div class="info-grid">
                <div class="info-item">
                    <h3>Contacteer Ons</h3>
                    <p><strong>Adres:</strong> <?php echo $contact['address']; ?></p>
                    <p><strong>Telefoon:</strong> <?php echo $contact['phone']; ?></p>
                    <p><strong>Email:</strong> info@pimaco-care.be</p>
                </div>
                <div class="info-item">
                    <h3>Openingsuren</h3>
                    <ul class="hours-list">
                        <?php foreach ($contact['hours'] as $hour): ?>
                            <li>
                                <span><?php echo $hour['day']; ?></span>
                                <span><?php echo $hour['time']; ?></span>
                            </li>
                        <?php
endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
