<?php
/**
 * Site footer.
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<footer class="sec footer" id="contact">
    <div class="vlak">
      <div class="gloed" style="left:1200px;top:-250px;width:900px;height:700px;"><div style="inset:-28.57% -22.22%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/footer-gloed-19b4e.svg' ) ); ?>" alt=""></div></div>
      <div class="gloed" style="left:-300px;top:-100px;width:800px;height:600px;"><div style="inset:-33.33% -25%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/footer-gloed-12968.svg' ) ); ?>" alt=""></div></div>
      <div class="gloed" style="left:1300px;top:300px;width:700px;height:500px;"><div style="inset:-40% -28.57%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/footer-gloed-22b03.svg' ) ); ?>" alt=""></div></div>
      <div class="diag"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/footer-diagonal.svg' ) ); ?>" alt=""></div>

      <div class="afsluiter">
        <h2><?php mirakel_html( 'site_contact_034', 'Kinderopvang in Amsterdam,<br>Amstelveen en De Ronde Venen.<br><em>Sinds 1992.</em>', 'Footer · Kinderopvang in Amsterdam,Amstelveen en De Rond…' ); ?></h2>
        <div class="acties">
          <a class="knop light" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok"><?php mirakel_text( 'site_contact_035', 'Plan een rondleiding', 'Footer · Plan een rondleiding' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop ghost" href="tel:+31206613035"><span class="blok"><?php mirakel_text( 'site_contact_036', 'Bel 020 661 30 35', 'Footer · Bel 020 661 30 35' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>

      <!-- Sticker -->
      <div class="sticker" aria-hidden="true">
        <div style="position:absolute;left:18px;top:18px;width:190px;height:190px;transform:rotate(12deg);">
          <svg viewBox="0 0 190 190" width="190" height="190" xmlns="http://www.w3.org/2000/svg">
            <defs><path id="ring" d="M95,21 a74,74 0 1,1 0,148 a74,74 0 1,1 0,-148"/></defs>
            <circle cx="95" cy="95" r="95" fill="#fff"/>
            <text font-family="Poppins, Arial, sans-serif" font-weight="600" font-size="14" fill="#13237b">
              <textPath href="#ring" textLength="462" lengthAdjust="spacing">IEDER KIND IS BIJZONDER • SINDS 1992 •</textPath>
            </text>
          </svg>
          <img src="<?php echo esc_url( mirakel_asset( 'svg/shared/sticker-m.svg' ) ); ?>" alt="" style="position:absolute;left:63px;top:68px;width:64px;height:54px;">
        </div>
      </div>

      <div class="menu-blok">
        <div class="chips">
          <?php mirakel_footer_menu(); ?>
        </div>
        <div class="volg-ons">
          <span><?php mirakel_text( 'site_contact_048', 'Volg ons', 'Footer · Volg ons' ); ?></span>
          <a class="soc" href="<?php echo esc_url( mirakel_social_url( 'instagram' ) ); ?>" aria-label="Instagram"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/social-instagram.svg' ) ); ?>" alt=""></a>
          <a class="soc" href="<?php echo esc_url( mirakel_social_url( 'facebook' ) ); ?>" aria-label="Facebook"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/social-facebook.svg' ) ); ?>" alt=""></a>
          <a class="soc" href="<?php echo esc_url( mirakel_social_url( 'linkedin' ) ); ?>" aria-label="LinkedIn"><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/social-linkedin.svg' ) ); ?>" alt=""></a>
        </div>
      </div>

      <address class="contact"><?php mirakel_html( 'site_contact_052', '
        <b>Hoofdkantoor</b>
        <span>Aalsmeerderweg 351</span>
        <span>1432 EA Aalsmeer</span>
        <a href="tel:+31206613035">020 661 30 35</a>
        <a href="mailto:info@kdvmirakel.nl">info@kdvmirakel.nl</a>
      ', 'Footer · Hoofdkantoor Aalsmeerderweg 351 1432 EA Aalsmee…' ); ?></address>

      <a class="logo-wit" href="<?php echo esc_url( mirakel_url( 'home' ) ); ?>" aria-label="Kinderopvang Mirakel, naar de homepage">
        <img class="m" src="<?php echo esc_url( mirakel_asset( 'svg/shared/logo-m-white.svg' ) ); ?>" alt="">
        <span class="word big"><?php mirakel_text( 'site_contact_054', 'irakel', 'Footer · irakel' ); ?></span>
        <span class="word small"><?php mirakel_text( 'site_contact_055', 'KINDEROPVANG', 'Footer · KINDEROPVANG' ); ?></span>
      </a>

      <p class="copy"><?php mirakel_html( 'site_contact_056', '© 2026 KINDEROPVANG MIRAKEL     <a href="#privacy">PRIVACY EN COOKIES</a>', 'Footer · © 2026 KINDEROPVANG MIRAKEL PRIVACY EN COOKIES' ); ?></p>
      <div class="credit"><span><?php mirakel_text( 'site_contact_057', 'Gemaakt met', 'Footer · Gemaakt met' ); ?></span><img src="<?php echo esc_url( mirakel_asset( 'svg/shared/heart.svg' ) ); ?>" alt=""><span><?php mirakel_html( 'site_contact_059', 'door <a href="https://www.studioubique.com" target="_blank" rel="noopener">Studio Ubique</a>', 'Footer · door Studio Ubique' ); ?></span></div>
    </div>
  </footer>
