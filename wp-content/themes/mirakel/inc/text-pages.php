<?php
/**
 * Text pages (page-templates/tekst.php): their fields, helpers and their own stylesheet and script.
 *
 * Fields "Tekstpagina" on pages with this template:
 *   tp_label, tp_titel, tp_accent, tp_intro, tp_knop_1, tp_knop_2   the hero
 *   tp_secties   sections: titel, anker, label, inhoud (text), vragen (vraag + antwoord: an accordion)
 *   tp_kom       show the shared "Kom gerust een keer kijken" block above the footer
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_TEXT_TEMPLATE = 'page-templates/tekst.php';

/** The Locaties overview (page-templates/locaties.php) uses the same hero, sections and stylesheet. */
const MIRAKEL_LOCATIONS_TEMPLATE = 'page-templates/locaties.php';

/** A field of the page being shown (ACF when active, else the raw meta). */
function mirakel_tp( $name, $id = null ) {
	$id = $id ?: get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $id );
	}
	return get_post_meta( $id, $name, true );
}

/** The sections, each with a unique anchor (the one filled in, else made from the title). */
function mirakel_tp_sections( $id ) {
	$out  = array();
	$used = array();
	foreach ( (array) mirakel_tp( 'tp_secties', $id ) as $row ) {
		if ( ! is_array( $row ) || '' === trim( (string) ( $row['titel'] ?? '' ) ) ) {
			continue;
		}
		$anchor = sanitize_title( ( $row['anker'] ?? '' ) ?: $row['titel'] );
		$base   = $anchor;
		for ( $n = 2; isset( $used[ $anchor ] ); $n++ ) {
			$anchor = $base . '-' . $n;
		}
		$used[ $anchor ] = true;
		$questions       = array_values(
			array_filter(
				(array) ( $row['vragen'] ?? array() ),
				fn( $v ) => is_array( $v ) && '' !== trim( (string) ( $v['vraag'] ?? '' ) )
			)
		);
		$out[] = array(
			'title'     => $row['titel'],
			'anchor'    => $anchor,
			'label'     => $row['label'] ?? '',
			'text'      => $row['inhoud'] ?? '',
			'questions' => $questions,
		);
	}
	return $out;
}

/** The contact form section (title and intro) when "Contactformulier tonen" is on, else null. */
function mirakel_tp_form( $id ) {
	if ( ! get_post_meta( $id, 'tp_formulier', true ) ) {
		return null;
	}
	return array(
		'title' => get_post_meta( $id, 'tp_formulier_titel', true ) ?: __( 'Stuur ons een bericht', 'mirakel' ),
		'text'  => (string) get_post_meta( $id, 'tp_formulier_tekst', true ),
	);
}

/** Whether the "Kom kijken" block shows (on, until the editor turns it off). */
function mirakel_tp_show_kom( $id ) {
	return ! metadata_exists( 'post', $id, 'tp_kom' ) || (bool) get_post_meta( $id, 'tp_kom', true );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_page_template( array( MIRAKEL_TEXT_TEMPLATE, MIRAKEL_LOCATIONS_TEMPLATE ) ) ) {
			return;
		}
		wp_enqueue_style( 'mirakel-tekst', MIRAKEL_URI . '/assets/css/tekst.css', array( 'mirakel' ), mirakel_asset_version( 'assets/css/tekst.css' ) );
		wp_enqueue_script( 'mirakel-tekst', MIRAKEL_URI . '/assets/js/tekst.js', array( 'mirakel' ), mirakel_asset_version( 'assets/js/tekst.js' ), true );
	},
	20
);

add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		$k = fn( $s ) => 'field_tp_' . $s;
		acf_add_local_field_group(
			array(
				'key'                   => 'group_mirakel_tekstpagina',
				'title'                 => 'Tekstpagina',
				'location'              => array(
					array( array( 'param' => 'page_template', 'operator' => '==', 'value' => MIRAKEL_TEXT_TEMPLATE ) ),
					array( array( 'param' => 'page_template', 'operator' => '==', 'value' => MIRAKEL_LOCATIONS_TEMPLATE ) ),
				),
				'position'              => 'acf_after_title',
				'hide_on_screen'        => array( 'the_content' ),
				'fields'                => array(
					array( 'key' => $k( 'tab_hero' ), 'label' => 'Bovenaan', 'type' => 'tab' ),
					array( 'key' => $k( 'label' ), 'label' => 'Label', 'name' => 'tp_label', 'type' => 'text', 'instructions' => 'De kleine regel boven de titel.' ),
					array( 'key' => $k( 'titel' ), 'label' => 'Titel', 'name' => 'tp_titel', 'type' => 'text', 'instructions' => 'Leeg = de titel van de pagina.', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'accent' ), 'label' => 'Titel, tweede deel', 'name' => 'tp_accent', 'type' => 'text', 'instructions' => 'In lichtere kleur achter de titel.', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'intro' ), 'label' => 'Intro', 'name' => 'tp_intro', 'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => $k( 'knop_1' ), 'label' => 'Knop 1', 'name' => 'tp_knop_1', 'type' => 'link', 'return_format' => 'array', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'knop_2' ), 'label' => 'Knop 2', 'name' => 'tp_knop_2', 'type' => 'link', 'return_format' => 'array', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'tab_secties' ), 'label' => 'Secties', 'type' => 'tab' ),
					array(
						'key'          => $k( 'secties' ),
						'label'        => 'Secties',
						'name'         => 'tp_secties',
						'type'         => 'repeater',
						'layout'       => 'block',
						'collapsed'    => $k( 'secties_titel' ),
						'button_label' => 'Voeg sectie toe',
						'instructions' => 'Elke sectie krijgt een anker en staat in de lijst "Op deze pagina".',
						'sub_fields'   => array(
							array( 'key' => $k( 'secties_titel' ), 'label' => 'Titel', 'name' => 'titel', 'type' => 'text', 'required' => 1, 'wrapper' => array( 'width' => 40 ) ),
							array( 'key' => $k( 'secties_anker' ), 'label' => 'Anker', 'name' => 'anker', 'type' => 'text', 'instructions' => 'Zonder #. Leeg = gemaakt van de titel.', 'wrapper' => array( 'width' => 30 ) ),
							array( 'key' => $k( 'secties_label' ), 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
							array( 'key' => $k( 'secties_inhoud' ), 'label' => 'Tekst', 'name' => 'inhoud', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ),
							array(
								'key'          => $k( 'secties_vragen' ),
								'label'        => 'Vragen (uitklappen)',
								'name'         => 'vragen',
								'type'         => 'repeater',
								'layout'       => 'block',
								'collapsed'    => $k( 'secties_vraag' ),
								'button_label' => 'Voeg vraag toe',
								'sub_fields'   => array(
									array( 'key' => $k( 'secties_vraag' ), 'label' => 'Vraag', 'name' => 'vraag', 'type' => 'text' ),
									array( 'key' => $k( 'secties_antwoord' ), 'label' => 'Antwoord', 'name' => 'antwoord', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ),
								),
							),
						),
					),
					array( 'key' => $k( 'tab_onder' ), 'label' => 'Onderaan', 'type' => 'tab' ),
					array( 'key' => $k( 'formulier' ), 'label' => 'Contactformulier tonen', 'name' => 'tp_formulier', 'type' => 'true_false', 'ui' => 1, 'instructions' => 'Het formulier "Contact (tekstpagina)" als laatste sectie; berichten gaan naar info@.' ),
					array( 'key' => $k( 'formulier_titel' ), 'label' => 'Titel formulier', 'name' => 'tp_formulier_titel', 'type' => 'text', 'placeholder' => 'Stuur ons een bericht', 'conditional_logic' => array( array( array( 'field' => $k( 'formulier' ), 'operator' => '==', 'value' => '1' ) ) ), 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'formulier_tekst' ), 'label' => 'Tekst boven het formulier', 'name' => 'tp_formulier_tekst', 'type' => 'textarea', 'rows' => 2, 'conditional_logic' => array( array( array( 'field' => $k( 'formulier' ), 'operator' => '==', 'value' => '1' ) ) ), 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => $k( 'kom' ), 'label' => 'Blok "Kom gerust een keer kijken" tonen', 'name' => 'tp_kom', 'type' => 'true_false', 'ui' => 1, 'default_value' => 1 ),
				),
			)
		);
	}
);

/** The hero of a text page: breadcrumb, label, title (+ lighter second part), intro and up to two buttons. */
function mirakel_tp_hero( $id, $defaults = array() ) {
	$f      = fn( $name ) => ( metadata_exists( 'post', $id, $name ) ? mirakel_tp( $name, $id ) : null ) ?? ( $defaults[ $name ] ?? '' );
	$label  = $f( 'tp_label' );
	$title  = $f( 'tp_titel' ) ?: get_the_title( $id );
	$accent = $f( 'tp_accent' );
	$intro  = $f( 'tp_intro' );
	$parent = wp_get_post_parent_id( $id );
	?>
<section class="sec tp-hero">
  <div class="tp-hero__in">
    <nav class="kruimel" aria-label="<?php esc_attr_e( 'Kruimelpad', 'mirakel' ); ?>">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'mirakel' ); ?></a>&nbsp; / &nbsp;<?php if ( $parent ) : ?><a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( get_the_title( $parent ) ); ?></a>&nbsp; / &nbsp;<?php endif; ?><span aria-current="page"><?php echo esc_html( get_the_title( $id ) ); ?></span>
    </nav>
    <?php if ( $label ) : ?>
      <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-7551e.svg' ) ); ?>" alt=""><?php echo esc_html( $label ); ?></div>
    <?php endif; ?>
    <h1><?php echo esc_html( $title ); ?><?php if ( $accent ) : ?> <span><?php echo esc_html( $accent ); ?></span><?php endif; ?></h1>
    <?php if ( $intro ) : ?>
      <p class="tp-hero__intro"><?php echo nl2br( esc_html( $intro ) ); ?></p>
    <?php endif; ?>
    <?php
    $buttons = array_filter( array( $f( 'tp_knop_1' ), $f( 'tp_knop_2' ) ) );
    if ( $buttons ) :
      ?>
      <div class="knoppen">
        <?php
        foreach ( array_values( $buttons ) as $i => $b ) :
          if ( empty( $b['url'] ) ) {
            continue;
          }
          $ext = ! empty( $b['target'] );
          ?>
          <a class="knop <?php echo 0 === $i ? 'dark' : 'light'; ?>" href="<?php echo esc_url( $b['url'] ); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>><span class="blok"><?php echo esc_html( $b['title'] ?: __( 'Lees meer', 'mirakel' ) ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
	<?php
}

/** The "Op deze pagina" anchors and the sections (with the contact form section when it is turned on). */
function mirakel_tp_body( $id ) {
	$sections = mirakel_tp_sections( $id );
	$form     = mirakel_tp_form( $id );
	if ( $form ) {
		$sections[] = array( 'title' => $form['title'], 'anchor' => 'formulier', 'form' => true );
	}
	if ( ! $sections ) {
		return;
	}
	$q = 0;
	?>
<section class="sec tp-body">
  <?php if ( count( $sections ) > 1 ) : ?>
    <nav class="tp-ankers" aria-label="<?php esc_attr_e( 'Op deze pagina', 'mirakel' ); ?>">
      <p class="tp-ankers__kop"><?php esc_html_e( 'Op deze pagina', 'mirakel' ); ?></p>
      <ul>
        <?php foreach ( $sections as $s ) : ?>
          <li><a href="#<?php echo esc_attr( $s['anchor'] ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  <?php endif; ?>
  <div class="tp-secties">
    <?php foreach ( $sections as $s ) : ?>
      <section class="tp-sectie" id="<?php echo esc_attr( $s['anchor'] ); ?>" aria-labelledby="<?php echo esc_attr( $s['anchor'] ); ?>-kop">
        <?php if ( ! empty( $s['label'] ) ) : ?>
          <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-7551e.svg' ) ); ?>" alt=""><?php echo esc_html( $s['label'] ); ?></div>
        <?php endif; ?>
        <h2 class="tp-sectie__kop" id="<?php echo esc_attr( $s['anchor'] ); ?>-kop"><?php echo esc_html( $s['title'] ); ?></h2>
        <?php if ( ! empty( $s['form'] ) ) : ?>
          <?php if ( $form['text'] ) : ?><p class="tp-tekst"><?php echo esc_html( $form['text'] ); ?></p><?php endif; ?>
          <?php mirakel_form( 'contact' ); ?>
          <p class="tp-privacy"><?php esc_html_e( 'We gebruiken je gegevens alleen om je bericht te beantwoorden en delen ze niet met anderen.', 'mirakel' ); ?><?php if ( get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Lees onze privacyverklaring', 'mirakel' ); ?></a>.<?php endif; ?></p>
        <?php endif; ?>
        <?php if ( ! empty( $s['text'] ) ) : ?>
          <div class="tp-tekst"><?php echo $s['text']; // phpcs:ignore WordPress.Security.EscapeOutput -- the editor's text, formatted by ACF (shortcodes work) ?></div>
        <?php endif; ?>
        <?php if ( ! empty( $s['questions'] ) ) : ?>
          <div class="tp-vragen">
            <?php
            foreach ( $s['questions'] as $item ) :
              $q++;
              $aid = 'tp-vraag-' . $q;
              ?>
              <div class="tp-vraag">
                <h3><button type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $aid ); ?>"><span class="q"><?php echo esc_html( $item['vraag'] ); ?></span><span class="teken" aria-hidden="true">+</span></button></h3>
                <div class="tp-antwoord tp-tekst" id="<?php echo esc_attr( $aid ); ?>" hidden><?php echo $item['antwoord']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
</section>
	<?php
}

/** URL of a page by its path (e.g. 'over-mirakel/onze-werkwijze'), with an optional anchor; the path itself when missing. */
function mirakel_page_url( $path, $fragment = '' ) {
	$page = get_page_by_path( $path );
	$url  = $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
	return $fragment ? $url . '#' . $fragment : $url;
}
