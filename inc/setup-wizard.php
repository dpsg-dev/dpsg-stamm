<?php
/**
 * Einrichtungs-Assistent unter Design → DPSG-Einrichtung.
 *
 * Schritte: Stamm, Kontakt & Impressum, Stufen & Gruppenstunden, Social Media,
 * Plugins und Abschluss (Datenschutz-Einstellungen, Beispielinhalte). Jeder
 * Schritt lässt sich überspringen, der Assistent jederzeit erneut aufrufen.
 *
 * @package DPSG_Stamm
 * @since   1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Schritte und Adressen
// ---------------------------------------------------------------------------

/**
 * Schritte des Assistenten.
 *
 * @return array  Schlüssel => Titel.
 */
function dpsg_stamm_wizard_steps() {
	return array(
		'stamm'     => 'Stamm',
		'kontakt'   => 'Kontakt & Impressum',
		'stufen'    => 'Stufen & Gruppenstunden',
		'social'    => 'Social Media',
		'plugins'   => 'Plugins',
		'abschluss' => 'Abschluss',
	);
}

/**
 * Adresse eines Schritts.
 *
 * @param  string $step  Schritt (leer: zuletzt besuchter Schritt).
 * @param  array  $args  Weitere Parameter.
 * @return string
 */
function dpsg_stamm_wizard_url( $step = '', array $args = array() ) {
	$args = array_merge( array( 'page' => 'dpsg-stamm-setup' ), $step ? array( 'step' => $step ) : array(), $args );
	return add_query_arg( $args, admin_url( 'themes.php' ) );
}

/**
 * Nachbar-Schritt.
 *
 * @param  string $step    Schritt.
 * @param  int    $offset  1 = nächster, -1 = vorheriger.
 * @return string          Leer, wenn es keinen gibt.
 */
function dpsg_stamm_wizard_sibling( $step, $offset ) {
	$keys  = array_keys( dpsg_stamm_wizard_steps() );
	$index = array_search( $step, $keys, true );
	if ( false === $index || ! isset( $keys[ $index + $offset ] ) ) {
		return '';
	}
	return $keys[ $index + $offset ];
}

/**
 * Aktueller Schritt: aus der Adresse, sonst der zuletzt besuchte (etwa wenn
 * ein Plugin nach der Aktivierung auf eine eigene Seite umgeleitet hat).
 *
 * @return string
 */
function dpsg_stamm_wizard_current_step() {
	$steps = dpsg_stamm_wizard_steps();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige.
	$step = isset( $_GET['step'] ) ? sanitize_key( wp_unslash( $_GET['step'] ) ) : '';
	if ( 'fertig' === $step || isset( $steps[ $step ] ) ) {
		return $step;
	}
	$last = (string) get_user_meta( get_current_user_id(), 'dpsg_stamm_wizard_step', true );
	return isset( $steps[ $last ] ) ? $last : 'stamm';
}

// ---------------------------------------------------------------------------
// Menü, Skripte, Styles
// ---------------------------------------------------------------------------

/**
 * Menüpunkt Design → DPSG-Einrichtung.
 */
function dpsg_stamm_setup_menu() {
	add_theme_page(
		'DPSG-Einrichtung',
		'DPSG-Einrichtung',
		'manage_options',
		'dpsg-stamm-setup',
		'dpsg_stamm_setup_page'
	);
}
add_action( 'admin_menu', 'dpsg_stamm_setup_menu' );

/**
 * Styles und Skripte nur auf der Seite des Assistenten laden.
 *
 * @param string $hook  Kennung der Admin-Seite.
 */
function dpsg_stamm_wizard_assets( $hook ) {
	if ( 'appearance_page_dpsg-stamm-setup' !== $hook ) {
		return;
	}
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'dpsg-stamm-wizard', get_theme_file_uri( 'assets/css/setup-wizard.css' ), array(), $version );

	$step = dpsg_stamm_wizard_current_step();
	$deps = array( 'jquery', 'wp-a11y' );
	if ( 'stamm' === $step ) {
		wp_enqueue_media();
	}
	if ( 'plugins' === $step ) {
		$deps[] = 'updates';
	}
	wp_enqueue_script( 'dpsg-stamm-wizard', get_theme_file_uri( 'assets/js/setup-wizard.js' ), $deps, $version, true );
	wp_localize_script(
		'dpsg-stamm-wizard',
		'dpsgStammWizard',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'dpsg_stamm_plugins' ),
			'defaultLogo' => dpsg_stamm_default_logo_url(),
			'plugins'     => 'plugins' === $step ? dpsg_stamm_plugins_for_js() : array(),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'dpsg_stamm_wizard_assets' );

// ---------------------------------------------------------------------------
// Seite
// ---------------------------------------------------------------------------

/**
 * Seite Design → DPSG-Einrichtung.
 */
function dpsg_stamm_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$step  = dpsg_stamm_wizard_current_step();
	$steps = dpsg_stamm_wizard_steps();
	if ( 'fertig' !== $step ) {
		update_user_meta( get_current_user_id(), 'dpsg_stamm_wizard_step', $step );
	}
	?>
	<div class="wrap dpsg-wizard">
		<h1>DPSG-Einrichtung</h1>
		<?php
		dpsg_stamm_wizard_messages();
		dpsg_stamm_wizard_nav( $step );

		if ( 'fertig' === $step ) {
			dpsg_stamm_wizard_step_fertig();
		} else {
			$index = array_search( $step, array_keys( $steps ), true ) + 1;
			echo '<h2>' . esc_html( sprintf( 'Schritt %1$d von %2$d: %3$s', $index, count( $steps ), $steps[ $step ] ) ) . '</h2>';
			call_user_func( 'dpsg_stamm_wizard_step_' . $step );
		}
		?>
	</div>
	<?php
}

/**
 * Hinweise nach dem Speichern.
 */
function dpsg_stamm_wizard_messages() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- nur Anzeige.
	$saved = isset( $_GET['dpsg_saved'] ) ? sanitize_key( wp_unslash( $_GET['dpsg_saved'] ) ) : '';
	$error = isset( $_GET['dpsg_error'] ) ? sanitize_key( wp_unslash( $_GET['dpsg_error'] ) ) : '';
	// phpcs:enable
	$steps = dpsg_stamm_wizard_steps();
	if ( 'email' === $error ) {
		echo '<div class="notice notice-error"><p>Die eingegebene E-Mail-Adresse ist ungültig und wurde nicht übernommen. Bitte gib sie noch einmal ein. Die übrigen Angaben sind gespeichert.</p></div>';
	} elseif ( isset( $steps[ $saved ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sprintf( '„%s“ gespeichert.', $steps[ $saved ] ) ) . '</p></div>';
	}
}

/**
 * Schrittliste zum Springen zwischen den Schritten.
 *
 * @param string $current  Aktueller Schritt.
 */
function dpsg_stamm_wizard_nav( $current ) {
	echo '<nav aria-label="Schritte des Assistenten"><ol class="dpsg-wizard-steps">';
	$number = 0;
	foreach ( dpsg_stamm_wizard_steps() as $key => $title ) {
		++$number;
		$done = dpsg_stamm_step_saved( $key ) || ( in_array( $key, array( 'plugins', 'abschluss' ), true ) && get_option( 'dpsg_stamm_wizard_done' ) );
		printf(
			'<li class="%1$s"><a href="%2$s"%3$s>%4$d. %5$s%6$s</a></li>',
			esc_attr( trim( ( $key === $current ? 'is-current' : '' ) . ( $done ? ' is-done' : '' ) ) ),
			esc_url( dpsg_stamm_wizard_url( $key ) ),
			$key === $current ? ' aria-current="step"' : '',
			(int) $number,
			esc_html( $title ),
			$done ? '<span class="dpsg-check" aria-hidden="true"> ✓</span><span class="screen-reader-text"> (erledigt)</span>' : ''
		);
	}
	echo '</ol></nav>';
}

/**
 * Formular eines Schritts öffnen.
 *
 * @param string $step  Schritt.
 */
function dpsg_stamm_wizard_form_open( $step ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="dpsg-wizard-form">';
	echo '<input type="hidden" name="action" value="dpsg_stamm_wizard">';
	echo '<input type="hidden" name="step" value="' . esc_attr( $step ) . '">';
	wp_nonce_field( 'dpsg_stamm_wizard_' . $step );
}

/**
 * Knöpfe Zurück / Speichern und weiter / Überspringen.
 *
 * @param string $step    Schritt.
 * @param string $submit  Beschriftung des Hauptknopfs ('' = ohne Formular, nur „Weiter“).
 */
function dpsg_stamm_wizard_buttons( $step, $submit = 'Speichern und weiter' ) {
	$prev = dpsg_stamm_wizard_sibling( $step, -1 );
	$next = dpsg_stamm_wizard_sibling( $step, 1 );
	echo '<p class="submit dpsg-wizard-buttons">';
	if ( $prev ) {
		echo '<a class="button" href="' . esc_url( dpsg_stamm_wizard_url( $prev ) ) . '">Zurück</a> ';
	}
	if ( '' !== $submit ) {
		echo '<button type="submit" class="button button-primary">' . esc_html( $submit ) . '</button> ';
		if ( $next ) {
			echo '<a class="dpsg-wizard-skip" href="' . esc_url( dpsg_stamm_wizard_url( $next ) ) . '">Überspringen</a>';
		}
	} elseif ( $next ) {
		echo '<a class="button button-primary" href="' . esc_url( dpsg_stamm_wizard_url( $next ) ) . '">Weiter</a>';
	}
	echo '</p>';
}

/**
 * Eingabefeld als Tabellenzeile.
 *
 * @param string $name   Feldname.
 * @param string $label  Beschriftung.
 * @param string $value  Wert.
 * @param array  $args   type (text, email, url, tel, textarea), description, placeholder, autocomplete.
 */
function dpsg_stamm_wizard_field( $name, $label, $value, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'type'         => 'text',
			'description'  => '',
			'placeholder'  => '',
			'autocomplete' => '',
		)
	);
	$id    = 'dpsg-' . str_replace( '_', '-', $name );
	$attrs = ' id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"';
	if ( '' !== $args['description'] ) {
		$attrs .= ' aria-describedby="' . esc_attr( $id . '-desc' ) . '"';
	}
	if ( '' !== $args['placeholder'] ) {
		$attrs .= ' placeholder="' . esc_attr( $args['placeholder'] ) . '"';
	}
	if ( '' !== $args['autocomplete'] ) {
		$attrs .= ' autocomplete="' . esc_attr( $args['autocomplete'] ) . '"';
	}

	echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $args['type'] ) {
		echo '<textarea' . $attrs . ' rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attribute oben maskiert.
	} else {
		echo '<input type="' . esc_attr( $args['type'] ) . '"' . $attrs . ' value="' . esc_attr( $value ) . '" class="regular-text">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attribute oben maskiert.
	}
	if ( '' !== $args['description'] ) {
		echo '<p class="description" id="' . esc_attr( $id . '-desc' ) . '">' . esc_html( $args['description'] ) . '</p>';
	}
	echo '</td></tr>';
}

// ---------------------------------------------------------------------------
// Schritt 1: Stamm
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_stamm() {
	$s       = dpsg_stamm_settings();
	$logo_id = dpsg_stamm_custom_logo_id();
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : dpsg_stamm_default_logo_url();
	?>
	<p>Name, Logo und Verbände deines Stammes. Alle Angaben lassen sich später hier oder im Website-Editor ändern.</p>
	<?php dpsg_stamm_wizard_form_open( 'stamm' ); ?>
	<table class="form-table" role="presentation">
		<?php
		dpsg_stamm_wizard_field(
			'blogname',
			'Name des Stammes',
			get_option( 'blogname' ),
			array(
				'description' => 'Titel der Website, z. B. „DPSG Stamm St. Georg Musterstadt“. Erscheint im Browser-Tab, im Footer und als Text zum Logo.',
			)
		);
		dpsg_stamm_wizard_field(
			'blogdescription',
			'Untertitel',
			get_option( 'blogdescription' ),
			array(
				'description' => 'Kurze Beschreibung, z. B. „Pfadfinden in Musterstadt“. Suchmaschinen zeigen sie oft neben dem Namen an.',
			)
		);
		?>
		<tr>
			<th scope="row">Logo</th>
			<td>
				<div class="dpsg-logo-preview"><img id="dpsg-logo-img" src="<?php echo esc_url( $logo ); ?>" alt=""></div>
				<p id="dpsg-logo-status" aria-live="polite"><?php echo $logo_id ? 'Aktuell: eigenes Logo aus der Mediathek.' : 'Aktuell: DPSG-Logo (Standard).'; ?></p>
				<input type="hidden" name="site_logo" id="dpsg-site-logo" value="<?php echo (int) $logo_id; ?>">
				<p class="dpsg-logo-buttons">
					<button type="button" class="button" id="dpsg-logo-select">Eigenes Logo auswählen</button>
					<button type="button" class="button-link" id="dpsg-logo-reset"<?php echo $logo_id ? '' : ' hidden'; ?>>DPSG-Logo verwenden</button>
				</p>
				<p class="description">Am besten ein Querformat mit transparentem Hintergrund (PNG oder SVG), mindestens 320 Pixel breit. Das DPSG-Logo dürfen nur DPSG-Gliederungen verwenden.</p>
				<noscript><p class="description">Ohne JavaScript änderst du das Logo im Website-Editor (Design → Editor).</p></noscript>
			</td>
		</tr>
	</table>

	<h3>Wir gehören dazu</h3>
	<p>Diese Angaben erscheinen auf der Startseite im Bereich „Wir gehören dazu“. Leere Felder werden dort nicht angezeigt.</p>
	<table class="form-table" role="presentation">
		<?php
		foreach (
			array(
				'dv'       => array( 'Diözesanverband', 'z. B. DPSG Diözesanverband Köln' ),
				'bezirk'   => array( 'Bezirk', 'z. B. Bezirk Bonn' ),
				'gemeinde' => array( 'Kirchengemeinde', 'z. B. Pfarrei St. Martin' ),
			) as $key => $labels
		) {
			dpsg_stamm_wizard_field( $key . '_name', $labels[0], $s[ $key . '_name' ], array( 'placeholder' => $labels[1] ) );
			dpsg_stamm_wizard_field(
				$key . '_url',
				$labels[0] . ': Website',
				$s[ $key . '_url' ],
				array(
					'type'        => 'url',
					'placeholder' => 'https://',
				)
			);
		}
		?>
	</table>
	<?php
	dpsg_stamm_wizard_buttons( 'stamm' );
	echo '</form>';
}

// ---------------------------------------------------------------------------
// Schritt 2: Kontakt & Impressum
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_kontakt() {
	$s = dpsg_stamm_settings();
	?>
	<p>Mit diesen Angaben füllt der Assistent Impressum und Kontaktseite. Das Impressum bleibt ein Entwurf: Prüfe es und veröffentliche es erst dann. Der Assistent ersetzt keine Rechtsberatung, im Zweifel helfen Vorstand oder Diözese.</p>
	<p>Hast du Impressum oder Kontaktseite schon selbst bearbeitet, ändert der Assistent sie nicht.</p>
	<?php dpsg_stamm_wizard_form_open( 'kontakt' ); ?>
	<table class="form-table" role="presentation">
		<?php
		dpsg_stamm_wizard_field(
			'anbieter',
			'Anbieter der Website',
			$s['anbieter'],
			array(
				'description' => 'Wer rechtlich hinter der Website steht, z. B. der Stamm als eingetragener Verein, ein Förderverein oder der Rechtsträger der Diözese.',
				'autocomplete' => 'organization',
			)
		);
		dpsg_stamm_wizard_field(
			'vertreten',
			'Vertreten durch',
			$s['vertreten'],
			array(
				'type'        => 'textarea',
				'description' => 'Namen und Funktion, z. B. „Max Mustermann und Maria Musterfrau (Stammesvorstand)“.',
			)
		);
		dpsg_stamm_wizard_field( 'strasse', 'Straße und Hausnummer', $s['strasse'], array( 'autocomplete' => 'street-address' ) );
		dpsg_stamm_wizard_field( 'plz_ort', 'PLZ und Ort', $s['plz_ort'], array( 'placeholder' => '12345 Musterstadt' ) );
		dpsg_stamm_wizard_field(
			'email',
			'E-Mail-Adresse',
			$s['email'],
			array(
				'type'         => 'email',
				'description'  => 'Erscheint im Impressum, auf der Kontaktseite und im Footer. Das Kontaktformular schickt Nachrichten an diese Adresse.',
				'autocomplete' => 'email',
			)
		);
		dpsg_stamm_wizard_field(
			'telefon',
			'Telefon (optional)',
			$s['telefon'],
			array(
				'type'         => 'tel',
				'autocomplete' => 'tel',
			)
		);
		dpsg_stamm_wizard_field(
			'register',
			'Registereintrag (optional)',
			$s['register'],
			array( 'description' => 'Nur bei eingetragenen Vereinen, z. B. „Amtsgericht Musterstadt, VR 1234“.' )
		);
		dpsg_stamm_wizard_field(
			'verantwortlich',
			'Verantwortlich für den Inhalt',
			$s['verantwortlich'],
			array( 'description' => 'Eine Person nach § 18 Abs. 2 MStV, nötig bei Websites mit eigenen Berichten und Meldungen. Die Anschrift übernimmt der Assistent von oben.' )
		);
		?>
	</table>
	<?php
	dpsg_stamm_wizard_buttons( 'kontakt' );
	echo '</form>';
}

// ---------------------------------------------------------------------------
// Schritt 3: Stufen & Gruppenstunden
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_stufen() {
	$saved = dpsg_stamm_step_saved( 'stufen' );
	$data  = dpsg_stamm_setting( 'stufen' );
	?>
	<p>Wähle die Stufen, die es in deinem Stamm gibt. Die Startseite zeigt nur diese Stufen (dazu immer „Leiter*innen“), die Seite „Gruppenstunden“ listet ihre Zeiten.</p>
	<?php dpsg_stamm_wizard_form_open( 'stufen' ); ?>
	<table class="widefat striped dpsg-stufen">
		<caption class="screen-reader-text">Stufen und Gruppenstunden</caption>
		<thead><tr><th scope="col">Gibt es bei uns</th><th scope="col">Gruppenstunde</th></tr></thead>
		<tbody>
		<?php
		foreach ( dpsg_stamm_stufen() as $key => $stufe ) {
			$entry  = ( is_array( $data ) && isset( $data[ $key ] ) && is_array( $data[ $key ] ) ) ? $data[ $key ] : array();
			$active = $saved ? ! empty( $entry['aktiv'] ) : true;
			$zeit   = isset( $entry['zeit'] ) ? $entry['zeit'] : '';
			printf(
				'<tr><th scope="row"><label><input type="checkbox" name="stufen[%1$s][aktiv]" value="1"%2$s> %3$s <span class="dpsg-alter">(%4$s)</span></label></th>'
				. '<td><label class="screen-reader-text" for="dpsg-zeit-%1$s">Gruppenstunde %3$s</label><input type="text" class="regular-text" id="dpsg-zeit-%1$s" name="stufen[%1$s][zeit]" value="%5$s" placeholder="z. B. Dienstag, 17:00–18:30 Uhr"></td></tr>',
				esc_attr( $key ),
				checked( $active, true, false ),
				esc_html( $stufe['name'] ),
				esc_html( $stufe['alter'] ),
				esc_attr( $zeit )
			);
		}
		?>
		</tbody>
	</table>
	<table class="form-table" role="presentation">
		<?php
		dpsg_stamm_wizard_field(
			'gs_ort',
			'Ort der Gruppenstunden',
			dpsg_stamm_setting( 'gs_ort' ),
			array(
				'type'        => 'textarea',
				'description' => 'Zum Beispiel Pfarrheim oder Gruppenraum mit Anschrift.',
			)
		);
		?>
	</table>
	<?php
	dpsg_stamm_wizard_buttons( 'stufen' );
	echo '</form>';
}

// ---------------------------------------------------------------------------
// Schritt 4: Social Media
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_social() {
	$links = dpsg_stamm_setting( 'social' );
	?>
	<p>Links zu euren Profilen. Die Startseite zeigt für jeden eingetragenen Link ein Symbol. Leere Felder werden nicht angezeigt, ohne Links entfällt der Bereich.</p>
	<?php dpsg_stamm_wizard_form_open( 'social' ); ?>
	<table class="form-table" role="presentation">
		<?php
		foreach ( dpsg_stamm_social_services() as $service => $name ) {
			dpsg_stamm_wizard_field(
				'social_' . $service,
				$name,
				is_array( $links ) && isset( $links[ $service ] ) ? $links[ $service ] : '',
				array(
					'type'        => 'url',
					'placeholder' => 'https://',
				)
			);
		}
		?>
	</table>
	<?php
	dpsg_stamm_wizard_buttons( 'social' );
	echo '</form>';
}

// ---------------------------------------------------------------------------
// Schritt 5: Plugins
// ---------------------------------------------------------------------------

/**
 * Plugins, die der Assistent zur Installation anbietet (aus dem Wiki,
 * „Empfohlene Plugins“). Reihenfolge = Installationsreihenfolge.
 *
 * @return array  Slug => array( name, purpose, note, requires ).
 */
function dpsg_stamm_recommended_plugins() {
	$plugins = array(
		'contact-form-7'          => array(
			'name'     => 'Contact Form 7',
			'purpose'  => 'Kontaktformular. Beim Abschluss legt der Assistent auf der Seite „Kontakt“ ein Formular mit Bestätigung der Datenschutzerklärung an.',
			'note'     => '',
			'requires' => array(),
		),
		'scout-reimbursement-pro' => array(
			'name'     => 'Scout Reimbursement Pro',
			'purpose'  => 'Auslagenerstattung: Belege hochladen, Freigabe durch den Vorstand per E-Mail, Benachrichtigung der Kasse.',
			'note'     => 'Benötigt Contact Form 7, das automatisch mit installiert wird.',
			'requires' => array( 'contact-form-7' ),
		),
		'foogallery'              => array(
			'name'     => 'FooGallery',
			'purpose'  => 'Fotogalerien mit Lightbox für Lager- und Aktionsfotos.',
			'note'     => 'Enthält das Freemius-SDK des Anbieters. Nutzungsdaten sendet es laut Plugin-Beschreibung nur nach deiner Zustimmung.',
			'requires' => array(),
		),
	);
	/**
	 * Plugins im Schritt „Plugins“ des Einrichtungs-Assistenten.
	 *
	 * @param array $plugins  Slug (wordpress.org) => array( name, purpose, note, requires ).
	 */
	return apply_filters( 'dpsg_stamm_recommended_plugins', $plugins );
}

/**
 * Plugin-Datei (z. B. contact-form-7/wp-contact-form-7.php) eines installierten
 * Plugins.
 *
 * @param  string $slug  Ordnername.
 * @return string        Leer, wenn nicht installiert.
 */
function dpsg_stamm_plugin_file( $slug ) {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	foreach ( array_keys( get_plugins() ) as $file ) {
		if ( 0 === strpos( $file, $slug . '/' ) ) {
			return $file;
		}
	}
	return '';
}

/**
 * Voraussetzungen eines Plugins laut wordpress.org (zwischengespeichert).
 *
 * @param  string $slug  Slug.
 * @return array         version, requires, requires_php oder error.
 */
function dpsg_stamm_plugin_info( $slug ) {
	$cache = get_site_transient( 'dpsg_stamm_plugin_info' );
	$cache = is_array( $cache ) ? $cache : array();
	// Jeder Eintrag hat seine eigene Gültigkeit: Fehler 15 Minuten, sonst 6 Stunden.
	if ( ! isset( $cache[ $slug ]['expires'] ) || $cache[ $slug ]['expires'] < time() ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		$info = plugins_api(
			'plugin_information',
			array(
				'slug'   => $slug,
				'fields' => array(
					'sections'     => false,
					'requires'     => true,
					'requires_php' => true,
				),
			)
		);
		$cache[ $slug ] = is_wp_error( $info ) || ! is_object( $info )
			? array(
				'error'   => true,
				'expires' => time() + 15 * MINUTE_IN_SECONDS,
			)
			: array(
				'version'      => isset( $info->version ) ? (string) $info->version : '',
				'requires'     => isset( $info->requires ) ? (string) $info->requires : '',
				'requires_php' => isset( $info->requires_php ) ? (string) $info->requires_php : '',
				'expires'      => time() + 6 * HOUR_IN_SECONDS,
			);
		set_site_transient( 'dpsg_stamm_plugin_info', $cache, 6 * HOUR_IN_SECONDS );
	}
	return $cache[ $slug ];
}

/**
 * Warum sich ein Plugin auf diesem Server nicht installieren lässt.
 *
 * @param  string $slug  Slug.
 * @return string        Leer, wenn nichts dagegen spricht (oder es unbekannt ist).
 */
function dpsg_stamm_plugin_problem( $slug ) {
	$plugins = dpsg_stamm_recommended_plugins();
	if ( ! dpsg_stamm_plugin_file( $slug ) ) {
		$info = dpsg_stamm_plugin_info( $slug );
		if ( ! empty( $info['requires_php'] ) && ! is_php_version_compatible( $info['requires_php'] ) ) {
			return sprintf( 'Benötigt PHP %1$s, dieser Server hat PHP %2$s. Frag deinen Hoster nach einem PHP-Update.', $info['requires_php'], PHP_VERSION );
		}
		if ( ! empty( $info['requires'] ) && ! is_wp_version_compatible( $info['requires'] ) ) {
			return sprintf( 'Benötigt WordPress %1$s, installiert ist %2$s. Aktualisiere zuerst WordPress.', $info['requires'], get_bloginfo( 'version' ) );
		}
	}
	foreach ( isset( $plugins[ $slug ]['requires'] ) ? $plugins[ $slug ]['requires'] : array() as $dep ) {
		$dep_problem = dpsg_stamm_plugin_problem( $dep );
		if ( '' !== $dep_problem ) {
			$name = isset( $plugins[ $dep ]['name'] ) ? $plugins[ $dep ]['name'] : $dep;
			return sprintf( 'Benötigt %1$s, das sich hier nicht installieren lässt: %2$s', $name, $dep_problem );
		}
	}
	return '';
}

/**
 * Darf der aktuelle Benutzer hier Plugins installieren?
 *
 * @return bool
 */
function dpsg_stamm_can_install_plugins() {
	return current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' ) && wp_is_file_mod_allowed( 'dpsg_stamm_setup_plugins' );
}

/**
 * Zustand aller angebotenen Plugins.
 *
 * @return array  Slug => array( name, installed, active, problem, requires ).
 */
function dpsg_stamm_plugins_for_js() {
	$out = array();
	foreach ( dpsg_stamm_recommended_plugins() as $slug => $plugin ) {
		$file         = dpsg_stamm_plugin_file( $slug );
		$out[ $slug ] = array(
			'name'      => $plugin['name'],
			'installed' => '' !== $file,
			'active'    => '' !== $file && is_plugin_active( $file ),
			'problem'   => dpsg_stamm_plugin_problem( $slug ),
			'requires'  => array_values( $plugin['requires'] ),
		);
	}
	return $out;
}

function dpsg_stamm_wizard_step_plugins() {
	$plugins     = dpsg_stamm_recommended_plugins();
	$state       = dpsg_stamm_plugins_for_js();
	$can_install = dpsg_stamm_can_install_plugins();
	?>
	<p>Diese Plugins empfiehlt das <a href="https://github.com/dpsg-dev/dpsg-stamm/wiki/Empfohlene-Plugins">Wiki des Themes</a>. Kreuze an, was du brauchst. Der Assistent installiert und aktiviert die Plugins über WordPress, wie unter Plugins → Installieren.</p>
	<p>Wichtig: Für jedes Plugin muss die Datenschutzerklärung ergänzt werden, etwa um einen Abschnitt zum Kontaktformular.</p>
	<?php if ( ! $can_install ) : ?>
		<div class="notice notice-warning inline"><p>Plugins kann hier nur installieren, wer dazu berechtigt ist; manche Hoster sperren die Installation auch ganz. Bitte eine Administratorin oder einen Administrator, die Plugins zu installieren, oder lade sie von wordpress.org herunter.</p></div>
	<?php endif; ?>
	<table class="widefat dpsg-plugins">
		<caption class="screen-reader-text">Empfohlene Plugins</caption>
		<thead><tr>
			<?php if ( $can_install ) : ?>
			<th scope="col" class="dpsg-col-check"><span class="screen-reader-text">Auswahl</span></th>
			<?php endif; ?>
			<th scope="col">Plugin</th><th scope="col">Wofür</th><th scope="col">Status</th>
		</tr></thead>
		<tbody>
		<?php
		foreach ( $plugins as $slug => $plugin ) :
			$s      = $state[ $slug ];
			$id     = 'dpsg-plugin-' . $slug;
			$status = $s['active'] ? 'Aktiv' : ( $s['installed'] ? 'Installiert, nicht aktiv' : 'Nicht installiert' );
			if ( ! $s['active'] && '' !== $s['problem'] ) {
				$status = 'Nicht möglich: ' . $s['problem'];
			}
			$disabled = $s['active'] || '' !== $s['problem'];
			?>
			<tr data-slug="<?php echo esc_attr( $slug ); ?>">
				<?php if ( $can_install ) : ?>
				<td class="dpsg-col-check"><input type="checkbox" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $slug ); ?>" aria-describedby="<?php echo esc_attr( $id . '-status' ); ?>"<?php disabled( $disabled ); ?><?php checked( $s['active'] ); ?>></td>
				<?php endif; ?>
				<td>
					<?php if ( $can_install ) : ?>
					<label for="<?php echo esc_attr( $id ); ?>"><strong><?php echo esc_html( $plugin['name'] ); ?></strong></label>
					<?php else : ?>
					<strong><?php echo esc_html( $plugin['name'] ); ?></strong>
					<?php endif; ?>
					<br><a href="<?php echo esc_url( 'https://wordpress.org/plugins/' . $slug . '/' ); ?>" target="_blank" rel="noopener noreferrer">auf wordpress.org<span class="screen-reader-text"> (öffnet in neuem Tab)</span></a>
				</td>
				<td><?php echo esc_html( $plugin['purpose'] ); ?><?php echo '' !== $plugin['note'] ? '<br><span class="description">' . esc_html( $plugin['note'] ) . '</span>' : ''; ?></td>
				<td class="dpsg-plugin-status<?php echo $s['active'] ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $id . '-status' ); ?>"><?php echo esc_html( $status ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<?php if ( $can_install ) : ?>
		<p class="dpsg-plugin-actions">
			<button type="button" class="button button-primary" id="dpsg-install-plugins">Ausgewählte installieren und aktivieren</button>
		</p>
		<div id="dpsg-plugin-log" role="status" aria-live="polite"></div>
		<p class="description">Manche Plugins zeigen nach der Aktivierung eine eigene Begrüßungsseite. Den Assistenten findest du danach wieder unter Design → DPSG-Einrichtung, er merkt sich den Schritt.</p>
		<noscript><p class="description">Für die Installation hier wird JavaScript benötigt. Alternativ: Plugins → Installieren.</p></noscript>
		<?php
		wp_print_request_filesystem_credentials_modal();
		wp_print_admin_notice_templates();
	endif;
	dpsg_stamm_wizard_buttons( 'plugins', '' );
}

/**
 * AJAX: angebotenes Plugin aktivieren (nach der Installation über wp.updates).
 */
function dpsg_stamm_ajax_activate_plugin() {
	check_ajax_referer( 'dpsg_stamm_plugins' );
	$slug    = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';
	$plugins = dpsg_stamm_recommended_plugins();
	if ( ! isset( $plugins[ $slug ] ) ) {
		wp_send_json_error( array( 'message' => 'Dieses Plugin bietet der Assistent nicht an.' ), 400 );
	}
	if ( ! function_exists( 'activate_plugin' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	wp_clean_plugins_cache( false );
	$file = dpsg_stamm_plugin_file( $slug );
	if ( '' === $file ) {
		wp_send_json_error( array( 'message' => 'Das Plugin ist nicht installiert.' ) );
	}
	if ( ! current_user_can( 'activate_plugin', $file ) ) {
		wp_send_json_error( array( 'message' => 'Du darfst dieses Plugin nicht aktivieren.' ), 403 );
	}
	if ( is_plugin_active( $file ) ) {
		wp_send_json_success( array( 'message' => 'Aktiv' ) );
	}
	$activated = activate_plugin( $file );
	if ( is_wp_error( $activated ) ) {
		wp_send_json_error( array( 'message' => wp_strip_all_tags( $activated->get_error_message() ) ) );
	}
	wp_send_json_success( array( 'message' => 'Aktiv' ) );
}
add_action( 'wp_ajax_dpsg_stamm_activate_plugin', 'dpsg_stamm_ajax_activate_plugin' );

// ---------------------------------------------------------------------------
// Schritt 6: Abschluss
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_abschluss() {
	$first = ! get_option( 'dpsg_stamm_wizard_done' );
	// Beim ersten Durchlauf sind Gravatar und Pingbacks zum Ausschalten
	// vorausgewählt, danach zeigen die Haken den aktuellen Stand.
	$avatars  = $first || ! get_option( 'show_avatars' );
	$pings    = $first || 'closed' === get_option( 'default_ping_status' );
	$comments = 'closed' === get_option( 'default_comment_status' );
	$done     = get_option( 'dpsg_stamm_setup_done' );
	?>
	<?php dpsg_stamm_wizard_form_open( 'abschluss' ); ?>
	<fieldset class="dpsg-fieldset">
		<legend><h3>Datenschutz-Einstellungen</h3></legend>
		<p><label><input type="checkbox" name="privacy_avatars" value="1" aria-describedby="dpsg-avatars-desc"<?php checked( $avatars ); ?>> Gravatar-Profilbilder ausschalten</label></p>
		<p class="description" id="dpsg-avatars-desc">Sonst lädt WordPress bei Kommentaren Profilbilder von gravatar.com, dabei gehen Daten an einen externen Dienst.</p>
		<p><label><input type="checkbox" name="privacy_pings" value="1" aria-describedby="dpsg-pings-desc"<?php checked( $pings ); ?>> Pingbacks und Trackbacks ausschalten</label></p>
		<p class="description" id="dpsg-pings-desc">Automatische Benachrichtigungen zwischen Websites, die heute vor allem für Spam genutzt werden.</p>
		<p><label><input type="checkbox" name="privacy_comments" value="1" aria-describedby="dpsg-comments-desc"<?php checked( $comments ); ?>> Kommentare für neue Beiträge ausschalten</label></p>
		<p class="description" id="dpsg-comments-desc">Bestehende Beiträge bleiben, wie sie sind. Einzelne Beiträge lassen sich weiterhin für Kommentare öffnen.</p>
	</fieldset>

	<fieldset class="dpsg-fieldset">
		<legend><h3>Seiten und Menüs</h3></legend>
		<p><label><input type="checkbox" name="demo" value="1" aria-describedby="dpsg-demo-desc" checked> Beispielseiten, Demo-Beiträge und Menüs anlegen bzw. ergänzen</label></p>
		<p class="description" id="dpsg-demo-desc">Was es schon gibt (gleicher Seitenname bzw. Menütitel), bleibt unverändert. Unveränderte Beispielseiten (Impressum, Kontakt, Gruppenstunden) bekommen deine Angaben. Die Beispielseiten werden sofort veröffentlicht, Impressum und Datenschutzerklärung als Entwurf angelegt.
		<?php
		if ( $done ) {
			echo esc_html( sprintf( ' Zuletzt ausgeführt mit Version %s.', $done ) );
		}
		?>
		</p>
	</fieldset>
	<?php
	dpsg_stamm_wizard_buttons( 'abschluss', 'Einrichtung abschließen' );
	echo '</form>';
}

// ---------------------------------------------------------------------------
// Fertig
// ---------------------------------------------------------------------------

function dpsg_stamm_wizard_step_fertig() {
	$links = array(
		array( home_url( '/' ), 'Website ansehen' ),
	);
	$drafts = array(
		'impressum'   => 'Impressum prüfen und veröffentlichen',
		'datenschutz' => 'Datenschutzerklärung anpassen und veröffentlichen',
	);
	foreach ( $drafts as $slug => $label ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && 'publish' !== $page->post_status ) {
			$links[] = array( get_edit_post_link( $page->ID, 'url' ), $label );
		}
	}
	$form_id = (int) get_option( 'dpsg_stamm_cf7_form_id' );
	if ( $form_id && 'wpcf7_contact_form' === get_post_type( $form_id ) ) {
		$links[] = array( admin_url( 'admin.php?page=wpcf7&post=' . $form_id . '&action=edit' ), 'Kontaktformular ansehen (Empfänger, Texte)' );
	}
	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		$links[] = array( get_edit_post_link( $front, 'url' ), 'Startseite bearbeiten und eigene Fotos einsetzen' );
	}
	?>
	<h2>Geschafft!</h2>
	<p>Die wichtigsten nächsten Schritte:</p>
	<ul class="dpsg-next-steps">
		<?php foreach ( $links as $link ) : ?>
			<li><a href="<?php echo esc_url( $link[0] ); ?>"><?php echo esc_html( $link[1] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<p>Den Assistenten kannst du jederzeit erneut aufrufen, um Angaben zu ändern: <a href="<?php echo esc_url( dpsg_stamm_wizard_url( 'stamm' ) ); ?>">zum ersten Schritt</a>.</p>
	<?php
}

// ---------------------------------------------------------------------------
// Speichern
// ---------------------------------------------------------------------------

/**
 * Formular eines Schritts speichern (admin-post.php?action=dpsg_stamm_wizard).
 */
function dpsg_stamm_wizard_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Du darfst die Einrichtung nicht ändern.', '', array( 'response' => 403 ) );
	}
	$step  = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
	$steps = dpsg_stamm_wizard_steps();
	if ( ! isset( $steps[ $step ] ) ) {
		wp_die( 'Unbekannter Schritt.', '', array( 'response' => 400 ) );
	}
	check_admin_referer( 'dpsg_stamm_wizard_' . $step );

	$text = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- oben geprüft.
	};
	$area = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- oben geprüft.
	};
	$url  = function ( $key ) use ( $text ) {
		return esc_url_raw( $text( $key ), array( 'http', 'https' ) );
	};
	$args = array();

	switch ( $step ) {
		case 'stamm':
			if ( '' !== $text( 'blogname' ) ) {
				update_option( 'blogname', $text( 'blogname' ) );
			}
			update_option( 'blogdescription', $text( 'blogdescription' ) );
			dpsg_stamm_wizard_save_logo( isset( $_POST['site_logo'] ) ? absint( $_POST['site_logo'] ) : 0 );
			$values = array();
			foreach ( array( 'dv', 'bezirk', 'gemeinde' ) as $key ) {
				$values[ $key . '_name' ] = $text( $key . '_name' );
				$values[ $key . '_url' ]  = $url( $key . '_url' );
			}
			dpsg_stamm_save_settings( 'stamm', $values );
			break;

		case 'kontakt':
			$email = sanitize_email( $text( 'email' ) );
			if ( '' !== $text( 'email' ) && ! is_email( $email ) ) {
				// Bisherige Adresse behalten, statt sie durch nichts zu ersetzen.
				$email = dpsg_stamm_setting( 'email' );
				$args  = array( 'dpsg_error' => 'email' );
			}
			dpsg_stamm_save_settings(
				'kontakt',
				array(
					'anbieter'       => $text( 'anbieter' ),
					'vertreten'      => $area( 'vertreten' ),
					'strasse'        => $text( 'strasse' ),
					'plz_ort'        => $text( 'plz_ort' ),
					'email'          => $email,
					'telefon'        => $text( 'telefon' ),
					'register'       => $text( 'register' ),
					'verantwortlich' => $text( 'verantwortlich' ),
				)
			);
			break;

		case 'stufen':
			// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- oben geprüft, Werte unten einzeln bereinigt.
			$input  = isset( $_POST['stufen'] ) && is_array( $_POST['stufen'] ) ? wp_unslash( $_POST['stufen'] ) : array();
			$stufen = array();
			foreach ( array_keys( dpsg_stamm_stufen() ) as $key ) {
				$row            = isset( $input[ $key ] ) && is_array( $input[ $key ] ) ? $input[ $key ] : array();
				$stufen[ $key ] = array(
					'aktiv' => ! empty( $row['aktiv'] ),
					'zeit'  => isset( $row['zeit'] ) ? sanitize_text_field( $row['zeit'] ) : '',
				);
			}
			dpsg_stamm_save_settings(
				'stufen',
				array(
					'stufen' => $stufen,
					'gs_ort' => $area( 'gs_ort' ),
				)
			);
			break;

		case 'social':
			$social = array();
			foreach ( array_keys( dpsg_stamm_social_services() ) as $service ) {
				$social[ $service ] = $url( 'social_' . $service );
			}
			dpsg_stamm_save_settings( 'social', array( 'social' => $social ) );
			break;

		case 'abschluss':
			dpsg_stamm_wizard_finish();
			return;
	}

	$target = isset( $args['dpsg_error'] ) ? $step : dpsg_stamm_wizard_sibling( $step, 1 );
	wp_safe_redirect( dpsg_stamm_wizard_url( $target, array_merge( array( 'dpsg_saved' => $step ), $args ) ) );
	exit;
}
add_action( 'admin_post_dpsg_stamm_wizard', 'dpsg_stamm_wizard_save' );

/**
 * Website-Logo setzen (0 = mitgeliefertes DPSG-Logo).
 *
 * @param int $id  Anhang-ID.
 */
function dpsg_stamm_wizard_save_logo( $id ) {
	if ( $id && wp_attachment_is_image( $id ) ) {
		update_option( 'site_logo', $id );
		set_theme_mod( 'custom_logo', $id );
	} elseif ( ! $id ) {
		delete_option( 'site_logo' );
		remove_theme_mod( 'custom_logo' );
	}
}

/**
 * Letzter Schritt: Datenschutz-Einstellungen übernehmen, Beispielinhalte
 * anlegen bzw. unveränderte Beispielseiten mit den Angaben füllen.
 */
function dpsg_stamm_wizard_finish() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- in dpsg_stamm_wizard_save() geprüft.
	$avatars  = ! empty( $_POST['privacy_avatars'] );
	$pings    = ! empty( $_POST['privacy_pings'] );
	$comments = ! empty( $_POST['privacy_comments'] );
	$demo     = ! empty( $_POST['demo'] );
	// phpcs:enable

	update_option( 'show_avatars', $avatars ? '0' : '1' );
	update_option( 'default_pingback_flag', $pings ? '0' : '1' );
	update_option( 'default_ping_status', $pings ? 'closed' : 'open' );
	update_option( 'default_comment_status', $comments ? 'closed' : 'open' );

	$result = $demo ? dpsg_stamm_setup_default_pages() : dpsg_stamm_refresh_existing_pages();

	update_option( 'dpsg_stamm_wizard_done', wp_get_theme()->get( 'Version' ) );
	delete_option( 'dpsg_stamm_needs_setup' );
	delete_user_meta( get_current_user_id(), 'dpsg_stamm_wizard_step' );
	set_transient( 'dpsg_stamm_setup_result_' . get_current_user_id(), $result, 10 * MINUTE_IN_SECONDS );

	wp_safe_redirect( dpsg_stamm_wizard_url( 'fertig', array( 'dpsg_setup_complete' => 1 ) ) );
	exit;
}

/**
 * Ohne Beispielinhalte: nur vorhandene, unveränderte Beispielseiten mit den
 * Angaben füllen.
 *
 * @return array  Ergebnis wie dpsg_stamm_setup_default_pages().
 */
function dpsg_stamm_refresh_existing_pages() {
	$result = array(
		'created'       => array(),
		'existing'      => array(),
		'updated'       => array(),
		'kept_modified' => array(),
		'errors'        => array(),
		'front_kept'    => '',
		'front_skipped' => false,
	);
	foreach ( dpsg_stamm_generated_pages() as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page ) {
			dpsg_stamm_refresh_page( $page->ID, $slug, $result );
		}
	}
	dpsg_stamm_contact_form( $result );
	return $result;
}
