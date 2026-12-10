<?php
/**
 * GitHub-Release Update-Checker für das DPSG Stamm Theme.
 *
 * Funktionsweise:
 *  1. Prüft einmal alle 6 Stunden via GitHub API ob eine neuere Version
 *     unter dpsg-dev/dpsg-stamm als Release verfügbar ist.
 *  2. Zeigt den WP-Standard-Update-Hinweis unter Design → Themes an.
 *  3. Ermöglicht automatisches 1-Klick-Update direkt aus dem WP-Admin.
 *
 * Update URI (seit v1.1.5):
 *  - style.css enthält "Update URI: https://github.com/dpsg-dev/dpsg-stamm".
 *    Damit bietet WordPress für dieses Theme keine Updates aus dem
 *    WordPress-Theme-Verzeichnis an, auch wenn dort jemand ein Theme mit
 *    demselben Ordnernamen veröffentlicht.
 *  - Updates kommen über den offiziellen Filter update_themes_github.com.
 *  - Zusätzlich bleibt inject_update() als Rückfallebene aktiv: WordPress
 *    bricht wp_update_themes() ab, bevor es update_themes_{$hostname}
 *    aufruft, wenn api.wordpress.org nicht erreichbar ist. Ohne Rückfallebene
 *    sähen solche Websites keine Theme-Updates.
 *
 * Voraussetzungen auf GitHub-Seite:
 *  - Release-Tag im Format "v1.1.0" (mit v-Prefix). Die Version im Tag muss
 *    mit "Version:" in style.css übereinstimmen, sonst bricht das Update ab.
 *  - Am Release eine ZIP-Datei angehängt deren Name mit "dpsg-stamm" beginnt
 *    und auf ".zip" endet, z.B. "dpsg-stamm-theme.zip". Die ZIP sollte den
 *    Ordner "dpsg-stamm-theme/" enthalten. Ohne dieses Asset fällt der Checker
 *    auf den GitHub-Zipball zurück.
 *  - fix_source_dir() benennt den entpackten Ordner in jedem Fall in den
 *    Ordnernamen des installierten Themes um (seit v1.1.4) und prüft das Paket
 *    (seit v1.1.5): Theme-Name, Parent-Theme und Version.
 *
 * Cache leeren: Dashboard → Aktualisierungen → „Erneut prüfen“ fragt auch
 * GitHub neu ab (siehe flush_on_force_check()).
 *
 * Datenschutz: Die Anfrage geht vom Webserver an die öffentliche GitHub-API,
 * nicht aus dem Browser der Besucher*innen. GitHub sieht dabei die IP-Adresse
 * des Servers, aber keine Daten von Besucher*innen der Website.
 *
 * @package DPSG_Stamm
 * @since   1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DPSG_Stamm_Update_Checker {

	/** GitHub repository: "owner/repo" */
	const REPO = 'dpsg-dev/dpsg-stamm';

	/** Muss exakt dem Header "Update URI" in style.css entsprechen. */
	const UPDATE_URI = 'https://github.com/dpsg-dev/dpsg-stamm';

	/** Erwarteter Theme-Name und Parent-Theme in jedem Update-Paket. */
	const THEME_NAME = 'DPSG Stamm';
	const PARENT     = 'twentytwentyfour';

	/** Transient-Key für den gecachten Release-Stand */
	const TRANSIENT = 'dpsg_stamm_github_release';

	/** Cache-Dauer bei erfolgreichem API-Abruf: 6 Stunden */
	const CACHE_TTL = 6 * HOUR_IN_SECONDS;

	/** Cache-Dauer bei fehlgeschlagenem API-Abruf: 30 Minuten */
	const CACHE_TTL_NEGATIVE = 30 * MINUTE_IN_SECONDS;

	/**
	 * Gültige Versionsnummern im Release-Tag, z. B. 1.2.1 oder 1.3.0-beta1.
	 *
	 * Seit v1.2.1: WordPress gibt die Versionsnummer eines Updates in den
	 * Update-Hinweisen ohne Maskierung aus. Ein Release-Tag mit HTML hätte
	 * sonst im Backend jeder Website Skript ausgeführt, schon beim Öffnen von
	 * Dashboard → Aktualisierungen.
	 */
	const VERSION_PATTERN = '/^\d+(\.\d+){1,3}(-[0-9A-Za-z.]+)?$/';

	/**
	 * WordPress-Theme-Slug (= Ordnername des Themes, i.d.R. "dpsg-stamm-theme").
	 * Wird aus dem tatsächlichen Ordner ermittelt, damit der Checker auch
	 * funktioniert, wenn das Theme in einem anders benannten Ordner liegt.
	 *
	 * @return string
	 */
	public static function slug() {
		return basename( dirname( __DIR__ ) );
	}

	/**
	 * Filter und Hooks registrieren.
	 */
	public static function register() {
		add_filter( 'update_themes_github.com',     array( __CLASS__, 'check_update' ), 10, 4 );
		add_filter( 'site_transient_update_themes', array( __CLASS__, 'inject_update' ) );
		add_filter( 'themes_api',                   array( __CLASS__, 'themes_api' ), 10, 3 );
		add_filter( 'upgrader_source_selection',    array( __CLASS__, 'fix_source_dir' ), 10, 4 );
		add_action( 'load-update-core.php',         array( __CLASS__, 'flush_on_force_check' ) );
	}

	/**
	 * Update-Daten im Format, das WordPress erwartet.
	 *
	 * @param  array $release  Ergebnis von get_latest_release().
	 * @return array
	 */
	private static function update_data( array $release ) {
		return array(
			'theme'        => self::slug(),
			'version'      => $release['version'],
			'new_version'  => $release['version'],
			'url'          => $release['html_url'],
			'package'      => $release['zip_url'],
			'requires'     => '6.6',
			'requires_php' => '7.4',
		);
	}

	/**
	 * Offizieller Weg (WordPress 6.1+): Update für Themes mit
	 * "Update URI: https://github.com/…" liefern.
	 *
	 * @param  array|false $update            Bisheriges Update (false).
	 * @param  array       $theme_data        Theme-Header inkl. UpdateURI.
	 * @param  string      $theme_stylesheet  Ordnername des Themes.
	 * @param  string[]    $locales           Sprachen.
	 * @return array|false
	 */
	public static function check_update( $update, $theme_data, $theme_stylesheet, $locales ) {
		if ( self::slug() !== $theme_stylesheet || ! isset( $theme_data['UpdateURI'] ) || self::UPDATE_URI !== untrailingslashit( $theme_data['UpdateURI'] ) ) {
			return $update;
		}

		$release = self::get_latest_release();
		if ( ! $release || empty( $release['zip_url'] ) ) {
			return $update;
		}

		return self::update_data( $release );
	}

	/**
	 * Rückfallebene: Update-Information beim Auslesen in den Transient
	 * einsetzen, auch wenn wp_update_themes() vorher abgebrochen ist (siehe
	 * Klassenbeschreibung).
	 *
	 * @param  mixed $transient  Aktueller Wert des site_transient_update_themes.
	 * @return mixed             Ggf. modifizierter Transient.
	 */
	public static function inject_update( $transient ) {
		if ( empty( $transient ) || ! is_object( $transient ) ) {
			return $transient;
		}

		$release   = self::get_latest_release();
		$installed = wp_get_theme( self::slug() )->get( 'Version' );

		if ( ! $release || ! $installed ) {
			return $transient;
		}

		if ( version_compare( $installed, $release['version'], '<' ) && ! empty( $release['zip_url'] ) ) {
			// Einen Eintrag, den WordPress schon über check_update() angelegt hat
			// (gleiches Paket), nicht überschreiben – er enthält zusätzlich "id".
			$current = isset( $transient->response[ self::slug() ] ) ? (array) $transient->response[ self::slug() ] : array();
			if ( ! isset( $current['package'] ) || $current['package'] !== $release['zip_url'] ) {
				$transient->response[ self::slug() ] = self::update_data( $release );
			}
			unset( $transient->no_update[ self::slug() ] );
		} else {
			// Aktuell → kein Update anbieten, auch keins aus einer fremden Quelle.
			unset( $transient->response[ self::slug() ] );
			$transient->no_update[ self::slug() ] = array(
				'theme'       => self::slug(),
				'new_version' => $installed,
				'url'         => self::UPDATE_URI,
				'package'     => '',
			);
		}

		return $transient;
	}

	/**
	 * Details für das "Version-Details"-Modal im WP-Admin liefern.
	 * Öffnet sich wenn der Admin auf "Details anzeigen" klickt.
	 *
	 * @param  mixed  $result  Bisheriges Ergebnis.
	 * @param  string $action  API-Aktion.
	 * @param  object $args    Übergabeparameter inkl. $args->slug.
	 * @return mixed
	 */
	public static function themes_api( $result, $action, $args ) {
		if ( 'theme_information' !== $action ) {
			return $result;
		}
		if ( empty( $args->slug ) || $args->slug !== self::slug() ) {
			return $result;
		}

		$release = self::get_latest_release();
		if ( ! $release ) {
			return $result;
		}

		return (object) array(
			'name'          => self::THEME_NAME,
			'slug'          => self::slug(),
			'version'       => $release['version'],
			'author'        => wp_get_theme( self::slug() )->get( 'Author' ),
			'homepage'      => self::UPDATE_URI,
			'download_link' => $release['zip_url'],
			'sections'      => array(
				'description' => __( 'Datenschutzfreundliches WordPress Block-Theme für DPSG-Stämme.', 'dpsg-stamm' ),
				'changelog'   => ! empty( $release['notes'] )
					? wpautop( esc_html( $release['notes'] ) )
					: '<p>' . esc_html__( 'Keine Release-Notes verfügbar.', 'dpsg-stamm' ) . '</p>',
			),
		);
	}

	/**
	 * Entpacktes Theme-Paket prüfen und in den Ordnernamen des installierten
	 * Themes umbenennen.
	 *
	 * Greift bei Updates dieses Themes (Update-Checker, 1-Klick, Auto-Update)
	 * und beim manuellen Hochladen eines Pakets dieses Themes. So landet auch
	 * ein GitHub-Zipball oder eine falsch gepackte ZIP im richtigen Ordner und
	 * die Website bleibt auf demselben Theme (inkl. aller Anpassungen aus dem
	 * Website-Editor).
	 *
	 * Bei Updates muss das Paket „DPSG Stamm“ mit Parent „twentytwentyfour“
	 * enthalten und genau die angekündigte Version haben (ist sie unbekannt,
	 * gilt das als Fehler). Sonst bricht das Update ab,
	 * bevor das installierte Theme angefasst wird.
	 *
	 * @param  string|WP_Error $source         Entpackter Quellordner.
	 * @param  string          $remote_source  Arbeitsordner des Upgraders.
	 * @param  WP_Upgrader     $upgrader       Upgrader-Instanz.
	 * @param  array           $hook_extra     Zusatzinfos (theme, type, action).
	 * @return string|WP_Error
	 */
	public static function fix_source_dir( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || ! $wp_filesystem ) {
			return $source;
		}

		$slug      = self::slug();
		$is_update = isset( $hook_extra['theme'] ) && $slug === $hook_extra['theme'];
		$is_upload = ! $is_update
			&& isset( $hook_extra['type'], $hook_extra['action'] )
			&& 'theme' === $hook_extra['type']
			&& 'install' === $hook_extra['action'];

		if ( ! $is_update && ! $is_upload ) {
			return $source;
		}

		$headers = self::package_headers( $source );
		$is_own  = self::THEME_NAME === $headers['Name'] && self::PARENT === $headers['Template'];

		if ( $is_upload && ! $is_own ) {
			return $source; // Ein anderes Theme – nicht unsere Sache.
		}

		if ( $is_update ) {
			if ( ! $is_own ) {
				return new WP_Error(
					'dpsg_stamm_wrong_package',
					__( 'Das Update-Paket enthält nicht das Theme „DPSG Stamm“. Das Update wurde abgebrochen, das installierte Theme ist unverändert.', 'dpsg-stamm' )
				);
			}

			// Beim Update muss feststehen, welche Version erwartet wird. Ist sie
			// unbekannt, wird abgebrochen (manuelle Uploads prüft das nicht).
			$expected = self::expected_version();
			if ( '' === $expected ) {
				return new WP_Error(
					'dpsg_stamm_unknown_version',
					__( 'Die erwartete Version des Updates ist unbekannt. Das Update wurde abgebrochen, das installierte Theme ist unverändert. Bitte unter Dashboard → Aktualisierungen „Erneut prüfen“ wählen und das Update erneut starten.', 'dpsg-stamm' )
				);
			}
			if ( $expected !== $headers['Version'] ) {
				return new WP_Error(
					'dpsg_stamm_wrong_version',
					sprintf(
						/* translators: 1: Version im Paket, 2: erwartete Version. */
						__( 'Das Update-Paket hat die Version %1$s, erwartet wurde %2$s. Das Update wurde abgebrochen, das installierte Theme ist unverändert.', 'dpsg-stamm' ),
						$headers['Version'] ? $headers['Version'] : '?',
						$expected
					)
				);
			}
		}

		$target = trailingslashit( $remote_source ) . $slug;
		if ( untrailingslashit( $source ) === $target ) {
			return $source;
		}

		if ( ! $wp_filesystem->move( untrailingslashit( $source ), $target, true ) ) {
			return new WP_Error(
				'dpsg_stamm_rename_failed',
				__( 'Das Theme-Paket konnte nicht in den richtigen Ordner verschoben werden.', 'dpsg-stamm' )
			);
		}

		return trailingslashit( $target );
	}

	/**
	 * Theme-Header aus style.css eines entpackten Pakets lesen (über die
	 * WordPress-Dateisystem-API).
	 *
	 * @param  string $source  Entpackter Quellordner.
	 * @return array{Name: string, Template: string, Version: string}
	 */
	private static function package_headers( $source ) {
		global $wp_filesystem;

		$headers = array( 'Name' => '', 'Template' => '', 'Version' => '' );
		$style   = trailingslashit( $source ) . 'style.css';
		if ( ! $wp_filesystem->exists( $style ) ) {
			return $headers;
		}

		$css = substr( (string) $wp_filesystem->get_contents( $style ), 0, 8192 );
		$map = array( 'Name' => 'Theme Name', 'Template' => 'Template', 'Version' => 'Version' );
		foreach ( $map as $key => $label ) {
			if ( preg_match( '/^[ \t\/*#@]*' . preg_quote( $label, '/' ) . ':(.*)$/mi', $css, $m ) ) {
				$headers[ $key ] = trim( _cleanup_header_comment( $m[1] ) );
			}
		}
		return $headers;
	}

	/**
	 * Version, die WordPress für dieses Theme gerade als Update installiert.
	 *
	 * @return string  Leer, wenn unbekannt.
	 */
	private static function expected_version() {
		$updates = get_site_transient( 'update_themes' );
		if ( is_object( $updates ) && isset( $updates->response[ self::slug() ]['new_version'] ) ) {
			return (string) $updates->response[ self::slug() ]['new_version'];
		}
		return '';
	}

	/**
	 * Nur Download-Adressen aus dem eigenen GitHub-Repository zulassen.
	 *
	 * Seit v1.2.1 werden Host und Pfad einzeln geprüft. Pfade mit „..“,
	 * kodierten Punkten oder Schrägstrichen, Zugangsdaten oder Ports sind
	 * ausgeschlossen, damit kein Umweg auf ein anderes Repository führt.
	 *
	 * @param  string $url  Download-URL aus der GitHub-API.
	 * @return bool
	 */
	public static function is_allowed_package_url( $url ) {
		$parts = wp_parse_url( (string) $url );
		if (
			! is_array( $parts )
			|| ! isset( $parts['scheme'], $parts['host'], $parts['path'] )
			|| 'https' !== $parts['scheme']
			|| isset( $parts['user'] ) || isset( $parts['pass'] ) || isset( $parts['port'] ) || isset( $parts['fragment'] )
		) {
			return false;
		}
		if ( preg_match( '#/\.{1,2}(/|$)|%2e|%2f|%5c|\\\\#i', $parts['path'] ) ) {
			return false;
		}
		$allowed = array(
			'github.com'     => '/' . self::REPO . '/releases/download/',
			'api.github.com' => '/repos/' . self::REPO . '/zipball/',
		);
		return isset( $allowed[ $parts['host'] ] ) && 0 === strpos( $parts['path'], $allowed[ $parts['host'] ] );
	}

	/**
	 * Ist das eine gültige Versionsnummer (siehe VERSION_PATTERN)?
	 *
	 * @param  mixed $version  Versionsnummer ohne „v“.
	 * @return bool
	 */
	public static function is_valid_version( $version ) {
		return is_string( $version ) && 1 === preg_match( self::VERSION_PATTERN, $version );
	}

	/**
	 * Neuesten GitHub-Release abrufen, gecacht via Transient.
	 *
	 * Gibt null zurück wenn:
	 *  - kein Internet / GitHub nicht erreichbar
	 *  - API-Rate-Limit überschritten (60 req/h für anonyme Zugriffe)
	 *  - negativer Cache aktiv (verhindert erneuten Versuch für 30 Min.)
	 *
	 * @return array|null  Assoziatives Array mit 'version', 'html_url',
	 *                     'zip_url', 'notes' – oder null bei Fehler.
	 *                     'zip_url' ist leer, wenn keine zulässige
	 *                     Download-Adresse gefunden wurde.
	 */
	public static function get_latest_release() {
		$cached = get_transient( self::TRANSIENT );

		// Negativer Cache aktiv → nicht erneut versuchen.
		if ( is_array( $cached ) && ! empty( $cached['_negative'] ) ) {
			return null;
		}

		// Positiver Cache vorhanden → direkt zurückgeben (nur mit gültiger
		// Versionsnummer, auch für Einträge aus älteren Versionen des Checkers).
		if ( is_array( $cached ) && ! empty( $cached['version'] ) && self::is_valid_version( $cached['version'] ) ) {
			return $cached;
		}

		// GitHub API abrufen.
		$response = wp_remote_get(
			'https://api.github.com/repos/' . self::REPO . '/releases/latest',
			array(
				'timeout' => 8,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'dpsg-stamm-theme/' . wp_get_theme( self::slug() )->get( 'Version' ),
				),
			)
		);

		// Fehler oder kein 200-Status → negativen Cache setzen.
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			set_transient( self::TRANSIENT, array( '_negative' => true ), self::CACHE_TTL_NEGATIVE );
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		$version = isset( $data['tag_name'] ) && is_string( $data['tag_name'] ) ? ltrim( $data['tag_name'], 'vV' ) : '';
		if ( ! self::is_valid_version( $version ) ) {
			set_transient( self::TRANSIENT, array( '_negative' => true ), self::CACHE_TTL_NEGATIVE );
			return null;
		}

		// ZIP-Asset bestimmen: bevorzuge explizites "dpsg-stamm*.zip"-Asset,
		// falle auf GitHub-Zipball zurück wenn keins vorhanden. Nur Adressen
		// aus dem eigenen Repository werden akzeptiert.
		$zip_url = isset( $data['zipball_url'] ) ? (string) $data['zipball_url'] : '';
		if ( ! self::is_allowed_package_url( $zip_url ) ) {
			$zip_url = '';
		}
		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if (
					! empty( $asset['name'] ) &&
					stripos( $asset['name'], 'dpsg-stamm' ) === 0 &&
					substr( strtolower( $asset['name'] ), -4 ) === '.zip' &&
					! empty( $asset['browser_download_url'] ) &&
					self::is_allowed_package_url( (string) $asset['browser_download_url'] )
				) {
					$zip_url = (string) $asset['browser_download_url'];
					break;
				}
			}
		}

		// Link „Details ansehen“ nur auf die Release-Seiten des Repositorys.
		$html_url = isset( $data['html_url'] ) && is_string( $data['html_url'] ) ? $data['html_url'] : '';
		if ( 0 !== strpos( $html_url, 'https://github.com/' . self::REPO . '/releases/' ) ) {
			$html_url = self::UPDATE_URI;
		}

		$release = array(
			'version'  => $version,
			'html_url' => $html_url,
			'zip_url'  => $zip_url,
			'notes'    => isset( $data['body'] ) && is_string( $data['body'] ) ? $data['body'] : '',
		);

		set_transient( self::TRANSIENT, $release, self::CACHE_TTL );

		return $release;
	}

	/**
	 * Transient manuell leeren – nützlich nach dem Veröffentlichen eines neuen
	 * Releases, damit WP den Update sofort anzeigt ohne 6h Wartezeit.
	 *
	 * Im Backend: Dashboard → Aktualisierungen → „Erneut prüfen“.
	 * Per WP-CLI:  wp eval "DPSG_Stamm_Update_Checker::flush_cache();"
	 */
	public static function flush_cache() {
		delete_transient( self::TRANSIENT );
	}

	/**
	 * „Erneut prüfen“ unter Dashboard → Aktualisierungen (update-core.php?force-check=1)
	 * leert auch den GitHub-Cache. Ersetzt den Parameter ?dpsg_flush_update_cache=1
	 * aus v1.1.0–1.1.3, der einen Nonce verlangte, den nirgends ein Link erzeugte.
	 */
	public static function flush_on_force_check() {
		// Nur lesend ausgewertet; WordPress verlangt für „Erneut prüfen“ selbst keinen Nonce.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['force-check'] ) && current_user_can( 'update_themes' ) ) {
			self::flush_cache();
		}
	}
}

// Checker registrieren.
DPSG_Stamm_Update_Checker::register();
