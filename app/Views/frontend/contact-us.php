<?= view('frontend/inc/header') ?>
<!-- Page Title -->
<section class="section-page-title text-center pb-0 breadcrumbs-bg">
    <div class="container">
        <div class="main-page-title pb-40">
            <div class="breadcrumbs pt-40">
                <a href="index.html" class="text-caption-01 cl-text-3 link">Home</a>
                <i class="icon icon-CaretRightThin cl-text-3"></i>
                <P class="text-caption-01">
                    Contact Us
                </P>
            </div>
            <h3>
                Let's talk
            </h3>
            <p class="text-body-1 cl-text-2">
                Get in touch with us for inquiries, support, or collaboration we’re here to help you.
            </p>
        </div>
    </div>
</section>
<!-- /Page Title -->



<!-- Map -->
<div class="section-map pb-0">
    <div class="container-fluid no-padding">
        <div class="wg-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d62886.806394036415!2d76.67959106157846!3d9.898482841532847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b07c40a315b6705%3A0x4a8f3d2b78b03d27!2sThodupuzha%2C%20Kerala!5e0!3m2!1sen!2sin!4v1785488947875!5m2!1sen!2sin"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
<!-- /Map -->

<!-- Contact -->

<?php if (!empty($contactLocations)) : ?>
<style>
    .showroom-location-container .contact-location-item {
        margin: 0;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .showroom-location-container .contact-location-item .content {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }
    .showroom-location-container .contact-brand-label {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #003800;
        background-color: #eef7f2;
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 8px;
        align-self: flex-start;
    }
    .showroom-location-container .contact-location-place {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
    }
    .showroom-location-container .contact-tel-link {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .showroom-location-container .contact-tel-link:hover {
        color: #003800;
        text-decoration: underline;
    }
    .showroom-location-container .contact-map-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: auto;
        padding-top: 12px;
        font-size: 14px;
        font-weight: 500;
        color: #003800;
        text-decoration: none;
    }
    .showroom-location-container .contact-map-link:hover {
        text-decoration: underline;
    }
</style>

<section class="showroom-location-container">
    <div class="container">
        <div class="adventage-container">
            <div class="row g-3 g-md-4 justify-content-center">
                <?php foreach ($contactLocations as $item) : ?>
                    <?php
                        $rawPhone     = trim((string) ($item['contact_number'] ?? ''));
                        $telHref      = preg_replace('/[^\d+]/', '', $rawPhone);
                        $placeId      = trim((string) ($item['address_id'] ?? ''));
                        $hasValidMap  = $placeId !== '' && preg_match('/^[A-Za-z0-9_-]{10,255}$/', $placeId);
                        $mapQueryText = trim((string) ($item['address'] ?? '')) ?: trim((string) ($item['location'] ?? ''));
                        $mapsUrl      = $hasValidMap
                            ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapQueryText) . '&query_place_id=' . rawurlencode($placeId)
                            : '';
                    ?>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex">
                        <div class="box-icon_V01 wow fadeInLeft contact-location-item">
                            <span class="icon">
                                <i class="icon-Armchair"></i>
                            </span>
                            <div class="content">
                                <?php if (!empty($item['brand_name'])) : ?>
                                    <span class="contact-brand-label"><?= esc($item['brand_name']) ?></span>
                                <?php endif; ?>
                                <h6 class="title"><?= esc($item['title']) ?></h6>
                                <?php if (!empty($item['location'])) : ?>
                                    <p class="contact-location-place cl-text-2"><?= esc($item['location']) ?></p>
                                <?php endif; ?>
                                <h3>
                                    <?php if ($telHref !== '') : ?>
                                        <a href="tel:<?= esc($telHref, 'attr') ?>" class="contact-tel-link">
                                            <?= esc($rawPhone) ?>
                                        </a>
                                    <?php else : ?>
                                        <?= esc($rawPhone) ?>
                                    <?php endif; ?>
                                </h3>
                                <p class="text cl-text-2"><?= nl2br(esc($item['address'])) ?></p>
                                <?php if ($hasValidMap) : ?>
                                    <a href="<?= esc($mapsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="contact-map-link">
                                        View on Google Maps
                                        <i class="icon icon-ArrowUpRight1"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>



<section class="section-contact flat-spacing">
    <div class="container contact-main-container">
        <div class="row gy-4 gy-md-5 gx-md-5 flex-wrap-reverse align-items-center">
            <div class="col-12 col-md-6 no-margin padding-top-bottom">
                <div class="col-left">
                    <div class="heading d-grid gap-8">
                        <h4>Get in touch with us</h4>
                        <h5 class="d-none">Perfect Heading SEO</h5>
                        <p class="cl-text-2">
                            Have questions or need the right plywood or laminate for your project? Reach out to our team
                            for reliable support.
                        </p>
                    </div>
                    <div class="grid-info sm-col-2 contact-info-main-container">
                        <div class="d-grid gap-8 contact-item">
                            <h6>Email:</h6>
                            <p>
                                <a href="mailto:info@levorahome.com" class="cl-text-2 link">
                                    info@levorahome.com
                                </a>
                            </p>
                        </div>

                        <div class="d-grid gap-8 contact-item">
                            <h6>Phone:</h6>
                            <p>
                                <a href="tel:+918113905557" class="cl-text-2 link">
                                    +91 8113905557
                                </a>
                            </p>
                        </div>

                        <div class="wd-full d-grid gap-8 contact-item">
                            <h6>Address:</h6>
                            <p>
                                <a href="#" target="_blank" class="cl-text-2 link">
                                    Suite 305, Metro Plaza, Edappally, Kochi 682024, India
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 contact-form-container no-margin padding-top-bottom">
                <!-- <h4 class="mb-8">Get In Touch</h4>
                <p class="mb-24 cl-text-2">
                    Use the form below to get in touch with the sales team
                </p> -->
                <form class="form-get">
                    <div class="form-content">
                        <div class="tf-grid-layout sm-col-2">
                            <fieldset class="tf-field">
                                <label for="contact-name" class="tf-lable fw-medium">
                                    Your Name
                                    <span class="text-primary">*</span>
                                </label>
                                <input type="text" id="contact-name" placeholder="Your Name*" required>
                            </fieldset>
                            <fieldset class="tf-field">
                                <label for="contact-email" class="tf-lable fw-medium">
                                    Your Email
                                    <span class="text-primary">*</span>
                                </label>
                                <input type="email" id="contact-email" placeholder="Your Email*" required>
                            </fieldset>
                        </div>
                        <fieldset class="tf-field">
                            <label for="contact-message" class="tf-lable fw-medium">
                                Your Message
                                <span class="text-primary">*</span>
                            </label>
                            <textarea id="contact-message" placeholder="Your Message*" required></textarea>
                        </fieldset>
                        <div class="checkbox-wrap">
                            <input class="tf-check flex-shrink-0" type="checkbox" id="agree-term-2">
                            <label for="agree-term-2">
                                Save my name, email, and website in this browser for the next time I comment.
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="tf-btn animate-btn">
                        Send message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>




<!-- /Contact -->

<!-- Page Contact Us End -->
<?= view('frontend/inc/footerLink') ?>


</body>

</html>