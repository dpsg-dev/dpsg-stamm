<?php
/**
 * Angaben aus dem Einrichtungs-Assistenten (Design → DPSG-Einrichtung).
 *
 * Die Angaben liegen in der Option dpsg_stamm_settings. Die Muster (Startseite,
 * Footer, Gruppenstunden) lesen sie bei jedem Aufruf. Solange ein Schritt nie
 * gespeichert wurde, zeigen die Muster die Beispielinhalte wie bis v1.1.5.
 *
 * @package DPSG_Stamm
 * @since   1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Standardwerte aller Angaben.
 *
 * @return array
 */
function dpsg_stamm_settings_defaults() {
	return array(
		// Schritt „Stamm“ (Name, Untertitel und Logo sind WordPress-Einstellungen).
		'bezirk_name'    => '',
		'bezirk_url'     => '',
		'dv_name'        => '',
		'dv_url'         => '',
		'gemeinde_name'  => '',
		'gemeinde_url'   => '',
		// Schritt „Kontakt & Impressum“.
		'anbieter'       => '',
		'vertreten'      => '',
		'strasse'        => '',
		'plz_ort'        => '',
		'email'          => '',
		'telefon'        => '',
		'register'       => '',
		'verantwortlich' => '',
		// Schritt „Stufen & Gruppenstunden“: Stufe => array( aktiv, zeit ).
		'stufen'         => array(),
		'gs_ort'         => '',
		// Schritt „Social Media“: Dienst => URL.
		'social'         => array(),
		// Gespeicherte Schritte: Schritt => Zeitstempel.
		'saved'          => array(),
	);
}

/**
 * Alle Angaben, ergänzt um Standardwerte.
 *
 * @return array
 */
function dpsg_stamm_settings() {
	$saved = get_option( 'dpsg_stamm_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), dpsg_stamm_settings_defaults() );
}

/**
 * Eine Angabe.
 *
 * @param  string $key  Schlüssel.
 * @return mixed
 */
function dpsg_stamm_setting( $key ) {
	$settings = dpsg_stamm_settings();
	return isset( $settings[ $key ] ) ? $settings[ $key ] : '';
}

/**
 * Wurde dieser Schritt des Assistenten schon einmal gespeichert?
 *
 * @param  string $step  Schritt (stamm, kontakt, stufen, social).
 * @return bool
 */
function dpsg_stamm_step_saved( $step ) {
	$saved = dpsg_stamm_setting( 'saved' );
	return is_array( $saved ) && ! empty( $saved[ $step ] );
}

/**
 * Angaben eines Schritts speichern und den Schritt als gespeichert markieren.
 *
 * @param string $step    Schritt.
 * @param array  $values  Bereinigte Werte (nur bekannte Schlüssel).
 */
function dpsg_stamm_save_settings( $step, array $values ) {
	$settings = dpsg_stamm_settings();
	foreach ( $values as $key => $value ) {
		if ( array_key_exists( $key, $settings ) && 'saved' !== $key ) {
			$settings[ $key ] = $value;
		}
	}
	$settings['saved'][ $step ] = time();
	update_option( 'dpsg_stamm_settings', $settings );
}

/**
 * Die Altersstufen der DPSG mit den Texten der Startseiten-Kacheln.
 *
 * @return array  Schlüssel => array( name, titel, alter, text, link, bild ).
 */
function dpsg_stamm_stufen() {
	return array(
		'biber'      => array(
			'name'  => 'Biber',
			'titel' => 'Bibergruppe',
			'alter' => 'unter 6 Jahre',
			'text'  => 'In den Bibergruppen lernen die Kinder schon vor dem Einstieg in die Wölflingsstufe das Abenteuer Pfadfinden kennen.',
			'link'  => 'Bibergruppen',
			'bild'  => 'placeholder-1.jpg',
		),
		'woelflinge' => array(
			'name'  => 'Wölflinge',
			'titel' => 'Wölflingsstufe',
			'alter' => 'ab 6 Jahren',
			'text'  => 'Die Wölflinge entdecken vor allem ihr alltägliches Umfeld und versuchen, es nach ihren Wünschen zu gestalten.',
			'link'  => 'Wölflingsstufe',
			'bild'  => 'placeholder-2.jpg',
		),
		'jupfis'     => array(
			'name'  => 'Jungpfadfinder*innen',
			'titel' => 'Jungpfadfinderstufe',
			'alter' => 'ab 9 Jahren',
			'text'  => 'Ab 9 Jahren kann man Jungpfadfinder*in werden. In der Jungpfadfinderstufe dreht sich alles um Abenteuer.',
			'link'  => 'Jungpfadfinderstufe',
			'bild'  => 'placeholder-3.jpg',
		),
		'pfadis'     => array(
			'name'  => 'Pfadfinder*innen',
			'titel' => 'Pfadistufe',
			'alter' => 'ab 12 Jahren',
			'text'  => 'Die Mitgliedschaft in der Pfadistufe beginnt frühestens mit 12 Jahren. Pfadfinder*innen wagen viel.',
			'link'  => 'Pfadistufe',
			'bild'  => 'placeholder-4.jpg',
		),
		'rover'      => array(
			'name'  => 'Rover*innen',
			'titel' => 'Roverstufe',
			'alter' => 'ab 15 Jahren',
			'text'  => 'Rover*innen sind unterwegs – nicht nur zu verschiedenen Orten, sondern auch auf dem Weg zu sich selbst.',
			'link'  => 'Roverstufe',
			'bild'  => 'placeholder-5.jpg',
		),
	);
}

/**
 * Stufen, die es im Stamm gibt, mit ihrer Gruppenstunde.
 *
 * Solange der Schritt „Stufen“ nie gespeichert wurde, sind alle Stufen dabei
 * (ohne Zeiten), wie bis v1.1.5.
 *
 * @return array  Schlüssel => Stufen-Daten aus dpsg_stamm_stufen() plus 'zeit'.
 */
function dpsg_stamm_active_stufen() {
	$all   = dpsg_stamm_stufen();
	$saved = dpsg_stamm_step_saved( 'stufen' );
	$data  = dpsg_stamm_setting( 'stufen' );
	$out   = array();
	foreach ( $all as $key => $stufe ) {
		$entry = ( is_array( $data ) && isset( $data[ $key ] ) && is_array( $data[ $key ] ) ) ? $data[ $key ] : array();
		if ( $saved && empty( $entry['aktiv'] ) ) {
			continue;
		}
		$stufe['zeit'] = $saved && isset( $entry['zeit'] ) ? (string) $entry['zeit'] : '';
		$out[ $key ]   = $stufe;
	}
	return $out;
}

/**
 * Social-Media-Dienste, die der Assistent abfragt (Dienst-Slug des
 * Social-Icon-Blocks => Name).
 *
 * @return array
 */
function dpsg_stamm_social_services() {
	return array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'mastodon'  => 'Mastodon',
	);
}

/**
 * Social-Media-Links für die Startseite.
 *
 * Solange der Schritt „Social Media“ nie gespeichert wurde: drei #-Links als
 * Beispiel wie bis v1.1.5. Danach nur die eingetragenen Links (auch keiner).
 *
 * @return array  Dienst => URL.
 */
function dpsg_stamm_social_links() {
	if ( ! dpsg_stamm_step_saved( 'social' ) ) {
		return array(
			'instagram' => '#',
			'facebook'  => '#',
			'youtube'   => '#',
		);
	}
	$links  = dpsg_stamm_setting( 'social' );
	$result = array();
	foreach ( array_keys( dpsg_stamm_social_services() ) as $service ) {
		if ( is_array( $links ) && ! empty( $links[ $service ] ) ) {
			$result[ $service ] = $links[ $service ];
		}
	}
	return $result;
}

/**
 * Einträge für den Bereich „Wir gehören dazu“ der Startseite.
 *
 * @return array  Liste von array( label, name, url ).
 */
function dpsg_stamm_verbaende() {
	$list = array(
		array(
			'label' => 'Bundesverband',
			'name'  => 'dpsg.de',
			'url'   => 'https://dpsg.de',
		),
	);

	if ( ! dpsg_stamm_step_saved( 'stamm' ) ) {
		$list[] = array(
			'label' => 'Diözese',
			'name'  => 'Diözesanverband',
			'url'   => '#',
		);
		$list[] = array(
			'label' => 'Kirchengemeinde',
			'name'  => 'Pfarrgemeinde',
			'url'   => '#',
		);
		return $list;
	}

	$settings = dpsg_stamm_settings();
	foreach (
		array(
			'dv'       => 'Diözese',
			'bezirk'   => 'Bezirk',
			'gemeinde' => 'Kirchengemeinde',
		) as $key => $label
	) {
		if ( '' !== $settings[ $key . '_name' ] ) {
			$list[] = array(
				'label' => $label,
				'name'  => $settings[ $key . '_name' ],
				'url'   => $settings[ $key . '_url' ],
			);
		}
	}
	return $list;
}

/**
 * E-Mail-Adresse als HTML-Entities, gegen einfache Adress-Sammler.
 *
 * Anders als antispambot() immer gleich: So bleibt der erzeugte Seiteninhalt
 * bei unveränderten Angaben identisch, und der Assistent legt beim erneuten
 * Durchlauf keine überflüssigen Revisionen an.
 *
 * @param  string $email  Mit is_email() geprüfte Adresse.
 * @return string         Nur Entities, darf nicht erneut maskiert werden.
 */
function dpsg_stamm_encode_email( $email ) {
	$out = '';
	foreach ( str_split( (string) $email ) as $char ) {
		$out .= '&#' . ord( $char ) . ';';
	}
	return $out;
}

/**
 * Text mit Zeilenumbrüchen als HTML (escaped, Zeilen mit <br>).
 *
 * @param  string $text  Text.
 * @return string
 */
function dpsg_stamm_lines_html( $text ) {
	$lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' );
	return implode( '<br>', array_map( 'esc_html', $lines ) );
}
