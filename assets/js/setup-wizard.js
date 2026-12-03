/**
 * Einrichtungs-Assistent (Design → DPSG-Einrichtung), seit v1.2.0.
 *
 * - Schritt „Stamm“: Logo aus der Mediathek wählen.
 * - Schritt „Plugins“: ausgewählte Plugins über den Installer von WordPress
 *   (wp.updates) installieren und danach per AJAX aktivieren.
 */
( function ( $ ) {
	'use strict';

	var settings = window.dpsgStammWizard || {};

	function speak( text ) {
		if ( window.wp && wp.a11y && wp.a11y.speak ) {
			wp.a11y.speak( text );
		}
	}

	// -----------------------------------------------------------------------
	// Logo
	// -----------------------------------------------------------------------

	function initLogo() {
		var $select = $( '#dpsg-logo-select' );
		if ( ! $select.length || ! window.wp || ! wp.media ) {
			return;
		}
		var $input = $( '#dpsg-site-logo' );
		var $img = $( '#dpsg-logo-img' );
		var $status = $( '#dpsg-logo-status' );
		var $reset = $( '#dpsg-logo-reset' );
		var frame;

		$select.on( 'click', function () {
			if ( ! frame ) {
				frame = wp.media( {
					title: 'Logo auswählen',
					library: { type: 'image' },
					button: { text: 'Als Logo verwenden' },
					multiple: false
				} );
				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
					$input.val( attachment.id );
					$img.attr( 'src', url );
					$status.text( 'Ausgewählt: ' + ( attachment.filename || 'eigenes Logo' ) + '. Wird mit „Speichern und weiter“ übernommen.' );
					$reset.prop( 'hidden', false );
					$select.trigger( 'focus' );
				} );
			}
			frame.open();
		} );

		$reset.on( 'click', function () {
			$input.val( 0 );
			$img.attr( 'src', settings.defaultLogo );
			$status.text( 'Ausgewählt: DPSG-Logo (Standard). Wird mit „Speichern und weiter“ übernommen.' );
			$reset.prop( 'hidden', true );
			$select.trigger( 'focus' );
		} );
	}

	// -----------------------------------------------------------------------
	// Plugins
	// -----------------------------------------------------------------------

	function initPlugins() {
		var $button = $( '#dpsg-install-plugins' );
		if ( ! $button.length ) {
			return;
		}
		var plugins = settings.plugins || {};
		var $log = $( '#dpsg-plugin-log' );
		var forced = {}; // Abhängigkeiten, die mit installiert werden müssen.
		var abort = null; // Bricht einen laufenden Durchgang ab (gesetzt während der Installation).

		// Server ohne direkten Dateizugriff: WordPress fragt FTP-Zugangsdaten ab.
		// Bricht jemand den Dialog ab, verwirft WordPress die Warteschlange.
		$( document ).on( 'credential-modal-cancel', function () {
			if ( abort ) {
				abort( 'Abgebrochen: Ohne Zugangsdaten zum Server kann WordPress hier keine Plugins installieren.' );
			}
		} );

		function $box( slug ) {
			return $( '#dpsg-plugin-' + slug );
		}

		function setStatus( slug, text, state ) {
			$( '#dpsg-plugin-' + slug + '-status' )
				.text( text )
				.toggleClass( 'is-active', 'active' === state )
				.toggleClass( 'is-error', 'error' === state );
		}

		// Wer ein Plugin mit Abhängigkeit ankreuzt, bekommt die Abhängigkeit dazu.
		function syncDependencies() {
			forced = {};
			$.each( plugins, function ( slug, plugin ) {
				if ( $box( slug ).is( ':checked' ) && ! plugin.active ) {
					$.each( plugin.requires || [], function ( i, dep ) {
						if ( plugins[ dep ] && ! plugins[ dep ].active ) {
							forced[ dep ] = true;
						}
					} );
				}
			} );
			$.each( plugins, function ( slug, plugin ) {
				if ( plugin.active || plugin.problem ) {
					return;
				}
				var $dep = $box( slug );
				if ( forced[ slug ] ) {
					$dep.prop( 'checked', true ).prop( 'disabled', true );
				} else if ( $dep.data( 'forced' ) ) {
					$dep.prop( 'disabled', false );
				}
				$dep.data( 'forced', !! forced[ slug ] );
			} );
		}
		$( '.dpsg-plugins input[type="checkbox"]' ).on( 'change', syncDependencies );

		function finish( results ) {
			var ok = results.filter( function ( r ) { return r.ok; } ).length;
			var failed = results.length - ok;
			var text = ok === 1 ? '1 Plugin ist aktiv.' : ok + ' Plugins sind aktiv.';
			if ( failed ) {
				text += ' ' + ( failed === 1 ? '1 Plugin konnte' : failed + ' Plugins konnten' ) + ' nicht eingerichtet werden, siehe Status.';
			}
			$log.text( 'Fertig. ' + text );
			$button.prop( 'disabled', false );
			syncDependencies();
		}

		$button.on( 'click', function ( event ) {
			var queue = [];
			$.each( plugins, function ( slug, plugin ) {
				if ( ! plugin.active && ! plugin.problem && $box( slug ).is( ':checked' ) ) {
					queue.push( slug );
				}
			} );
			if ( ! queue.length ) {
				$log.text( 'Bitte zuerst mindestens ein Plugin ankreuzen, das noch nicht aktiv ist.' );
				return;
			}

			$button.prop( 'disabled', true );
			$log.text( 'Plugins werden eingerichtet, bitte warten …' );
			if ( wp.updates && wp.updates.maybeRequestFilesystemCredentials ) {
				wp.updates.maybeRequestFilesystemCredentials( event );
			}

			var results = [];
			var failedSlugs = {};
			var current = '';

			abort = function ( message ) {
				abort = null;
				queue = [];
				if ( current && ! plugins[ current ].active ) {
					setStatus( current, plugins[ current ].installed ? 'Installiert, nicht aktiv' : 'Nicht installiert' );
				}
				$log.text( message );
				speak( message );
				$button.prop( 'disabled', false );
				syncDependencies();
			};

			function done( slug, ok, message ) {
				results.push( { slug: slug, ok: ok } );
				if ( ok ) {
					plugins[ slug ].active = true;
					plugins[ slug ].installed = true;
					$box( slug ).prop( 'checked', true ).prop( 'disabled', true );
					setStatus( slug, 'Aktiv', 'active' );
					speak( plugins[ slug ].name + ' ist aktiv.' );
				} else {
					failedSlugs[ slug ] = true;
					setStatus( slug, 'Fehler: ' + message, 'error' );
					speak( plugins[ slug ].name + ': ' + message );
				}
				next();
			}

			function activate( slug ) {
				setStatus( slug, 'Wird aktiviert …' );
				$.post( settings.ajaxUrl, {
					action: 'dpsg_stamm_activate_plugin',
					slug: slug,
					_ajax_nonce: settings.nonce
				} ).done( function ( response ) {
					if ( response && response.success ) {
						done( slug, true );
					} else {
						done( slug, false, response && response.data && response.data.message ? response.data.message : 'Aktivierung fehlgeschlagen.' );
					}
				} ).fail( function ( xhr ) {
					var message = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message ? xhr.responseJSON.data.message : 'Aktivierung fehlgeschlagen (Serverfehler ' + xhr.status + ').';
					done( slug, false, message );
				} );
			}

			function next() {
				if ( ! abort ) {
					return; // Durchgang wurde abgebrochen.
				}
				var slug = queue.shift();
				current = slug || '';
				if ( ! slug ) {
					abort = null;
					finish( results );
					return;
				}
				var plugin = plugins[ slug ];
				var missing = ( plugin.requires || [] ).filter( function ( dep ) { return failedSlugs[ dep ]; } );
				if ( missing.length ) {
					done( slug, false, 'übersprungen, weil ' + plugins[ missing[ 0 ] ].name + ' nicht eingerichtet werden konnte.' );
					return;
				}
				if ( plugin.installed ) {
					activate( slug );
					return;
				}
				setStatus( slug, 'Wird installiert …' );
				wp.updates.installPlugin( {
					slug: slug,
					success: function () {
						plugin.installed = true;
						activate( slug );
					},
					error: function ( response ) {
						// Falsche FTP-Zugangsdaten: beim nächsten Klick erneut abfragen.
						if ( response && 'unable_to_connect_to_filesystem' === response.errorCode ) {
							wp.updates.filesystemCredentials.available = false;
							abort( 'Die Verbindung zum Server ist fehlgeschlagen: ' + response.errorMessage + ' Bitte erneut auf „Ausgewählte installieren und aktivieren“ klicken und die Zugangsdaten prüfen.' );
							return;
						}
						done( slug, false, response && response.errorMessage ? response.errorMessage : 'Installation fehlgeschlagen.' );
					}
				} );
			}

			next();
		} );

		syncDependencies();
	}

	$( function () {
		initLogo();
		initPlugins();
	} );
}( jQuery ) );
