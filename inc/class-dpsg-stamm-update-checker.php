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
 * Voraussetzungen auf GitHub-Seite:
 *  - Release-Tag im Format "v1.1.0" (mit v-Prefix)
 *  - Am Release eine ZIP-Datei angehängt deren Name mit "dpsg-stamm" beginnt
 *    und auf ".zip" endet, z.B. "dpsg-stamm-theme.zip". Die ZIP muss den
 *    Ordner "dpsg-stamm-theme/" enthalten (nicht die Dateien direkt im
 *    Wurzelverzeichnis). Ohne dieses Asset fällt der Checker auf den
 *    GitHub-Zipball zurück (Ordner "dpsg-dev-dpsg-stamm-<hash>").
 *  - Seit v1.1.4 benennt fix_source_dir() den entpackten Ordner in jedem Fall
 *    in den Ordnernamen des installierten Themes um. Bis v1.1.3 hat WordPress
 *    bei einem falschen Ordnernamen das Theme in einen neuen Ordner installiert
 *    und die Website darauf umgeschaltet; alle Anpassungen aus dem
 *    Website-Editor waren danach weg.
 *
 * Cache leeren: Dashboard → Aktualisierungen → „Erneut prüfen“ fragt auch
 * GitHub neu ab (siehe flush_on_force_check()).
 *
 * Keine personenbezogenen Daten werden an GitHub übermittelt.
 * GitHub erhält nur eine anonyme GET-Anfrage an die öffentliche API.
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

	/** Transient-Key für den gecachten Release-Stand */
	const TRANSIENT = 'dpsg_stamm_github_release';

	/** Cache-Dauer bei erfolgreichem API-Abruf: 6 Stunden */
	const CACHE_TTL = 6 * HOUR_IN_SECONDS;

	/** Cache-Dauer bei fehlgeschlagenem API-Abruf: 30 Minuten */
	const CACHE_TTL_NEGATIVE = 30 * MINUTE_IN_SECONDS;

	/**
	 * Filter und Hooks registrieren.
	 */
	public static function register() {
		add_filter( 'site_transient_update_themes', array( __CLASS__, 'inject_update' ) );
		add_filter( 'themes_api',                   array( __CLASS__, 'themes_api'    ), 10, 3 );
		add_filter( 'upgrader_source_selection',    array( __CLASS__, 'fix_source_dir' ), 10, 4 );
		add_action( 'load-update-core.php',         array( __CLASS__, 'flush_on_force_check' ) );
	}

	/**
	 * Update-Information in den WP-Themes-Transient injizieren.
	 * WordPress prüft diesen Transient beim Laden des Theme-Screens
	 * und zeigt bei Bedarf den roten Update-Hinweis an.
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
			// Neuere Version verfügbar → Update-Eintrag setzen.
			$transient->response[ self::slug() ] = array(
				'theme'        => self::slug(),
				'new_version'  => $release['version'],
				'url'          => $release['html_url'],
				'package'      => $release['zip_url'],
				'requires'     => '6.6',
				'requires_php' => '7.4',
			);
		} else {
			// Aktuell → no_update-Liste pflegen (für korrekte WP-Admin-Anzeige).
			$transient->no_update[ self::slug() ] = array(
				'theme'       => self::slug(),
				'new_version' => $installed,
				'url'         => 'https://github.com/' . self::REPO,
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
			'name'          => 'DPSG Stamm',
			'slug'          => self::slug(),
			'version'       => $release['version'],
			'author'        => wp_get_theme( self::slug() )->get( 'Author' ),
			'homepage'      => 'https://github.com/' . self::REPO,
			'download_link' => $release['zip_url'],
			'sections'      => array(
				'description' => __( 'Datenschutzkonformes WordPress Block-Theme für DPSG-Stämme.', 'dpsg-stamm' ),
				'changelog'   => ! empty( $release['notes'] )
					? wpautop( esc_html( $release['notes'] ) )
					: '<p>' . esc_html__( 'Keine Release-Notes verfügbar.', 'dpsg-stamm' ) . '</p>',
			),
		);
	}

	/**
	 * Entpackten Ordner eines Theme-Pakets in den Ordnernamen des installierten
	 * Themes umbenennen.
	 *
	 * Greift bei Updates dieses Themes (Update-Checker, 1-Klick, Auto-Update)
	 * und beim manuellen Hochladen eines Pakets, dessen style.css den Namen
	 * „DPSG Stamm“ trägt. So landet auch ein GitHub-Zipball oder eine falsch
	 * gepackte ZIP im richtigen Ordner und die Website bleibt auf demselben
	 * Theme (inkl. aller Anpassungen aus dem Website-Editor).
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
			&& 'install' === $hook_extra['action']
			&& self::is_own_package( $source );

		if ( ! $is_update && ! $is_upload ) {
			return $source;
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
	 * Prüft, ob ein entpacktes Paket dieses Theme enthält.
	 *
	 * @param  string $source  Entpackter Quellordner.
	 * @return bool
	 */
	private static function is_own_package( $source ) {
		$style = trailingslashit( $source ) . 'style.css';
		if ( ! file_exists( $style ) ) {
			return false;
		}
		$data = get_file_data( $style, array( 'Name' => 'Theme Name' ) );
		return 'DPSG Stamm' === $data['Name'];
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
	 */
	public static function get_latest_release() {
		$cached = get_transient( self::TRANSIENT );

		// Negativer Cache aktiv → nicht erneut versuchen.
		if ( is_array( $cached ) && ! empty( $cached['_negative'] ) ) {
			return null;
		}

		// Positiver Cache vorhanden → direkt zurückgeben.
		if ( is_array( $cached ) && ! empty( $cached['version'] ) ) {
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

		if ( empty( $data['tag_name'] ) ) {
			set_transient( self::TRANSIENT, array( '_negative' => true ), self::CACHE_TTL_NEGATIVE );
			return null;
		}

		// ZIP-Asset bestimmen: bevorzuge explizites "dpsg-stamm*.zip"-Asset,
		// falle auf GitHub-Zipball zurück wenn keins vorhanden.
		$zip_url = isset( $data['zipball_url'] ) ? $data['zipball_url'] : '';
		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if (
					! empty( $asset['name'] ) &&
					stripos( $asset['name'], 'dpsg-stamm' ) === 0 &&
					substr( strtolower( $asset['name'] ), -4 ) === '.zip' &&
					! empty( $asset['browser_download_url'] )
				) {
					$zip_url = $asset['browser_download_url'];
					break;
				}
			}
		}

		$release = array(
			'version'  => ltrim( $data['tag_name'], 'vV' ),
			'html_url' => isset( $data['html_url'] ) ? $data['html_url'] : 'https://github.com/' . self::REPO,
			'zip_url'  => $zip_url,
			'notes'    => isset( $data['body'] ) ? $data['body'] : '',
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
