<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo animated-logo"><i class="fas fa-bullseye"></i> <span>AdsSpy</span></a>
                <p><?php echo get_setting('footer_description'); ?></p>
                <div class="footer-social">
                    <?php
                    $social_links = get_social_links();
                    foreach ($social_links as $link):
                        ?>
                        <a href="<?php echo $link->url; ?>" target="_blank" aria-label="<?php echo $link->name; ?>"><i
                                class="<?php echo $link->icon_class; ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="footer-links">
                <h4>Product</h4>
                <ul>
                    <?php
                    $product_pages = get_footer_pages('Product');
                    foreach ($product_pages as $page):
                        ?>
                        <li><a
                                href="<?php echo URLROOT; ?>/pages/show/<?php echo $page->slug; ?>"><?php echo $page->title; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Company</h4>
                <ul>
                    <?php
                    $company_pages = get_footer_pages('Company');
                    foreach ($company_pages as $page):
                        ?>
                        <li><a
                                href="<?php echo URLROOT; ?>/pages/show/<?php echo $page->slug; ?>"><?php echo $page->title; ?></a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!empty(get_setting('contact_email'))): ?>
                        <li><a href="mailto:<?php echo get_setting('contact_email'); ?>"
                                style="font-size: 13px; opacity: 0.8; text-transform: none;"><i class="fas fa-envelope"
                                    style="font-size: 11px; margin-right: 5px;"></i>
                                <?php echo get_setting('contact_email'); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty(get_setting('support_email'))): ?>
                        <li><a href="mailto:<?php echo get_setting('support_email'); ?>"
                                style="font-size: 13px; opacity: 0.8; text-transform: none;"><i class="fas fa-headset"
                                    style="font-size: 11px; margin-right: 5px;"></i>
                                <?php echo get_setting('support_email'); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php
            $legal_pages = get_footer_pages('Legal');
            if (!empty($legal_pages)):
                ?>
                <div class="footer-links">
                    <h4>Legal</h4>
                    <ul>
                        <?php foreach ($legal_pages as $page): ?>
                            <li><a
                                    href="<?php echo URLROOT; ?>/pages/show/<?php echo $page->slug; ?>"><?php echo $page->title; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        <div class="footer-bottom"
            style="border-top: 1px solid rgba(255,255,255,0.05); padding-top: 30px; margin-top: 50px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div class="footer-copyright">
                <p style="margin: 0; font-size: 14px; color: var(--text-muted);">
                    <?php echo get_setting('footer_copyright'); ?></p>
            </div>

            <div class="payment-methods"
                style="display: flex; gap: 15px; align-items: center; opacity: 0.6; transition: opacity 0.3s;">
                <i class="fab fa-cc-visa" style="font-size: 24px;" title="Visa"></i>
                <i class="fab fa-cc-mastercard" style="font-size: 24px;" title="Mastercard"></i>
                <i class="fab fa-cc-paypal" style="font-size: 24px;" title="PayPal"></i>
                <i class="fab fa-cc-stripe" style="font-size: 24px;" title="Stripe"></i>
                <i class="fab fa-apple-pay" style="font-size: 32px;" title="Apple Pay"></i>
                <i class="fab fa-google-pay" style="font-size: 32px;" title="Google Pay"></i>
            </div>

            <div class="footer-bottom-links" style="display: flex; gap: 20px;">
                <?php $bottom_links = get_footer_bottom_links(); ?>
                <?php foreach ($bottom_links as $link): ?>
                    <?php
                    $url = !empty($link->link_content)
                        ? URLROOT . '/pages/bottom/' . $link->slug
                        : $link->link_url;
                    ?>
                    <a href="<?php echo $url; ?>"
                        style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><?php echo $link->link_text; ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <style>
            .payment-methods:hover {
                opacity: 1 !important;
            }

            .payment-methods i {
                transition: transform 0.3s ease;
                cursor: pointer;
            }

            .payment-methods i:hover {
                transform: translateY(-3px);
            }

            @media (max-width: 768px) {
                .footer-bottom {
                    justify-content: center !important;
                    text-align: center;
                }
            }
        </style>
    </div>
</footer>
<script src="<?php echo URLROOT; ?>/assets/js/main.js"></script>
</body>

</html>