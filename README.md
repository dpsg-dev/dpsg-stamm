# DPSG Stamm Theme

Ein datenschutzfreundliches und auf Barrierefreiheit ausgerichtetes WordPress Block-Child-Theme für DPSG Stämme, basierend auf Twenty Twenty-Four. Datenschutz und Barrierefreiheit der fertigen Website hängen auch von ihren Inhalten und Einstellungen ab.

## Voraussetzungen

| Anforderung | Version |
|---|---|
| WordPress | 6.6 oder höher |
| PHP | 7.4 oder höher |
| Parent-Theme | Twenty Twenty-Four (muss aktiv installiert sein) |

## Installation

### Per WordPress-Backend
1. [dpsg-stamm-theme.zip herunterladen](https://github.com/dpsg-dev/dpsg-stamm/releases/latest/download/dpsg-stamm-theme.zip)
2. **Theme-ZIP hochladen**: Gehe zu *Design → Designs → Design hochladen* und lade `dpsg-stamm-theme.zip` hoch.
3. **Theme aktivieren**: Klicke auf „Aktivieren".
4. **Einrichtungs-Assistent**: Nach der Aktivierung erscheint ein Admin-Hinweis. Der Assistent fragt die wichtigsten Angaben ab, installiert auf Wunsch empfohlene Plugins und legt Beispielseiten an (siehe unten). Wer lieber leer startet, wählt „Nein danke“.

> **Ordnername:** Beim Upload über das WordPress-Backend heißt der Theme-Ordner `dpsg-stamm-theme`. Seit Version 1.1.4 landen Updates immer im installierten Ordner, auch wenn das Update-Paket anders benannt ist.

### Live-Demo im Browser
👉 [In WordPress Playground öffnen](https://playground.wordpress.net/#%7B%22landingPage%22%3A%22%2F%22%2C%22steps%22%3A%5B%7B%22step%22%3A%22installTheme%22%2C%22themeZipFile%22%3A%7B%22resource%22%3A%22url%22%2C%22url%22%3A%22https%3A%2F%2Fdownloads.wordpress.org%2Ftheme%2Ftwentytwentyfour.1.4.zip%22%7D%2C%22options%22%3A%7B%22activate%22%3Afalse%7D%7D%2C%7B%22step%22%3A%22installTheme%22%2C%22themeZipFile%22%3A%7B%22resource%22%3A%22url%22%2C%22url%22%3A%22https%3A%2F%2Fgithub.com%2Fdpsg-dev%2Fdpsg-stamm%2Freleases%2Flatest%2Fdownload%2Fdpsg-stamm-theme.zip%22%7D%2C%22options%22%3A%7B%22activate%22%3Atrue%7D%7D%5D%7D)

## Funktionen

- **Lokale Schriften (Arvo & Lato)** – keine Anfragen an Google Fonts
- **Emojis deaktiviert** – verhindert externe Anfragen an `s.w.org`
- **DPSG-Farbpalette** – DPSG Blau (`#003056`), DPSG Rot (`#810a1a`) und die weiteren CI-Farben als Theme-Presets
- **Block Patterns** – vorgefertigte Inhaltsmuster für Startseite, Leitungsteam, Termine, FAQ, Downloads und Schutzkonzept
- **Fallback-Beitragsbild** – bei fehlendem Featured Image wird automatisch ein Platzhalterbild eingeblendet
- **Einrichtungs-Assistent** – Name, Logo, Kontakt, Impressum, Stufen, Gruppenstunden und Social Media in wenigen Schritten; empfohlene Plugins per Klick

## Einrichtungs-Assistent

Unter *Design → DPSG-Einrichtung* führt der Assistent in sechs Schritten durch die Einrichtung. Jeder Schritt lässt sich überspringen, und der Assistent lässt sich jederzeit erneut aufrufen, um Angaben zu ändern.

| Schritt | Was passiert mit den Angaben |
|---|---|
| **Stamm** | Name und Untertitel der Website, Logo aus der Mediathek. Diözesanverband, Bezirk und Kirchengemeinde erscheinen auf der Startseite unter „Wir gehören dazu“. |
| **Kontakt & Impressum** | Füllen den Impressum-Entwurf und die Kontaktseite; die E-Mail-Adresse erscheint im Footer und ist Empfänger des Kontaktformulars. |
| **Stufen & Gruppenstunden** | Die Startseite zeigt nur die Stufen, die es im Stamm gibt, mit ihrer Gruppenstunde. Die Seite „Gruppenstunden“ listet die Zeiten als Tabelle. |
| **Social Media** | Nur eingetragene Profile erscheinen als Symbol auf der Startseite. |
| **Plugins** | Installiert und aktiviert die Plugins aus dem Wiki: Contact Form 7, Scout Reimbursement Pro (braucht Contact Form 7) und FooGallery. Der Assistent prüft vorher, ob PHP- und WordPress-Version passen. |
| **Abschluss** | Datenschutz-Einstellungen (Gravatar, Pingbacks, Kommentare) und Beispielinhalte. Ist Contact Form 7 aktiv, legt er ein Kontaktformular mit Bestätigung der Datenschutzerklärung an. |

Startseite, Footer und Gruppenstunden lesen die Angaben bei jedem Aufruf. Wer Startseite oder Gruppenstunden-Seite im Editor bearbeitet und speichert, macht daraus feste Blöcke; diese Seiten folgen den Angaben danach nicht mehr. Impressum und Kontaktseite füllt der Assistent nur, solange sie noch genau so sind, wie das Theme sie angelegt hat. Was du selbst bearbeitet hast, ändert er nicht; das Ergebnis nennt diese Seiten. Ohne Angaben im Assistenten zeigt das Theme die Beispielinhalte wie bisher.

## Logo einrichten

Im Header erscheint das Website-Logo. Solange keins gesetzt ist, zeigt das Theme das mitgelieferte DPSG-Logo.

- Unter *Design → Editor* im Bereich mit Titel, Untertitel, Logo und Icon ein Logo aus der Mediathek wählen, **oder**
- im Website-Editor den Header öffnen, das Logo anklicken und *Ersetzen* wählen.

Beides setzt dasselbe Website-Logo. Es erscheint sofort im Header, auch im Editor.

> **Header vor v1.1.4 im Editor angepasst?** Dann enthält der gespeicherte Header noch das alte Bild-Logo. Es funktioniert weiter (Website-Logo oder selbst gewähltes Bild). Wer auf den neuen Header umsteigen möchte: im Website-Editor *Vorlagenteile → Header* öffnen und im Menü (⋮) *Zurücksetzen* wählen. Dasselbe gilt für den Footer.

Eigene Logos bitte nicht in den Theme-Ordner (`assets/images/`) legen: Der Ordner wird bei jedem Theme-Update komplett ersetzt.

> **SVG-Logos:** WordPress erlaubt standardmäßig keinen SVG-Upload in die Mediathek. Entweder das Logo als PNG exportieren oder ein Plugin wie *Safe SVG* nutzen, das SVG-Dateien beim Upload bereinigt.

## Startseite bearbeiten

Die Startseite zeigt den Inhalt der Seite, die unter *Einstellungen → Lesen → Deine Homepage zeigt → Eine statische Seite* ausgewählt ist. Der Setup-Assistent legt dafür die Seite „Startseite“ an und befüllt sie mit dem Startseiten-Pattern.

1. Gehe zu *Seiten → Startseite* und bearbeite die Inhalte wie jede andere Seite.
2. Die Startseite nutzt das Template „Startseite (volle Breite, ohne Titel)“, damit das Hero-Bild über die volle Breite geht und kein Seitentitel erscheint. Das Template kann in der Seitenleiste des Editors unter *Template* auch für andere Seiten gewählt werden.

## Beitragsseite „Aktuelles“

Der Setup-Assistent legt die Seite „Aktuelles“ an und stellt sie unter *Einstellungen → Lesen* als Beitragsseite ein – aber nur, wenn dort noch keine Beitragsseite eingestellt ist. Die Seite selbst bleibt leer; WordPress zeigt auf ihr alle Beiträge als Karten mit Seitennavigation (Vorlage `templates/home.html`). Kategorien, Schlagwörter und Monatsarchive nutzen dieselbe Darstellung (`templates/archive.html`).

Auf der Startseite erscheint unter „Aktuelle Meldungen“ der Button „Alle Meldungen“, sobald eine Beitragsseite eingestellt ist.

> **Installation vor v1.1.5?** Unter *Design → DPSG-Einrichtung* den Assistenten erneut ausführen: Er legt „Aktuelles“ an und stellt die Beitragsseite ein. Vorhandene Menüs ändert er nicht – den Menüpunkt „Aktuelles“ bitte unter *Design → Editor → Navigation* selbst ergänzen.

## Navigation einrichten

Der Setup-Assistent legt die Menüs „DPSG Hauptnavigation“ (Header) und „DPSG Footer Navigation“ (Footer) an und verknüpft sie automatisch. Ohne Setup zeigt WordPress sein Standardmenü.

1. Gehe zu *Design → Editor → Navigation*.
2. Bearbeite die vorhandenen Menüs oder lege neue an und verlinke deine Seiten.
3. Ein anderes Menü im Header oder Footer auswählen: Vorlagenteil öffnen, Navigationsblock anklicken und in der Seitenleiste das Menü wählen.

Menüpunkte, die auf Seiten verweisen, nutzen immer die aktuelle Adresse der Seite. Ein Umzug auf eine andere Domain oder ein geänderter Slug bricht die Links also nicht.

Im Footer sind Impressum und Datenschutz auch auf dem Smartphone direkt sichtbar (kein Burger-Menü).

## Inhalte anpassen

Der Setup-Assistent legt Impressum und Datenschutzerklärung als **Entwürfe** an. Sie müssen geprüft bzw. mit den echten Stammes-Daten befüllt und veröffentlicht werden. Für jedes Plugin (z. B. Kontaktformular, Galerie) ist ein Abschnitt in der Datenschutzerklärung nötig; bis dahin blendet WordPress die Links im Footer aus. Alle anderen Beispielseiten und die Demo-Beiträge werden **sofort veröffentlicht** – Texte, Termine und Kontaktdaten darin sind Platzhalter und sollten vor dem Livegang ersetzt werden. Vorhandene Seiten, Beiträge und Menüs mit gleichem Namen lässt der Assistent unverändert. Unter *Design → DPSG-Einrichtung* lässt er sich jederzeit erneut ausführen, etwa um eine gelöschte Beispielseite wiederherzustellen. Das Impressum und die Datenschutzerklärung sind **rechtlich verpflichtend** – bitte mit dem Vorstand oder dem Datenschutzbeauftragten des e.V. abstimmen.

## Lizenz

Der Theme-Code steht unter der **GNU General Public License v2.0 oder höher** (Lizenztext: `LICENSE`).  
Weitere Informationen: https://www.gnu.org/licenses/gpl-2.0.html

### Lizenzierung von Assets

Das in diesem Theme enthaltene **DPSG-Logo** (`assets/images/logo.svg`) unterliegt **nicht** der GPL-Lizenz.  
Es ist Eigentum der **Deutschen Pfadfinderschaft Sankt Georg (DPSG)** und darf ausschließlich von autorisierten DPSG-Gruppen (Stämme, Bezirke, Diözesen) verwendet werden.  
Eine Nutzung durch Dritte ohne ausdrückliche Genehmigung der DPSG ist nicht gestattet.

Weitere Informationen zur Markenpolitik der DPSG: https://dpsg.de

### Verwendete Drittkomponenten

| Asset | Lizenz | Quelle |
|---|---|---|
| Schrift Arvo | SIL Open Font License 1.1 – Lizenztext: `assets/fonts/OFL-Arvo.txt` | Google Fonts / lokal eingebunden |
| Schrift Lato | SIL Open Font License 1.1 – Lizenztext: `assets/fonts/OFL-Lato.txt` | Google Fonts / lokal eingebunden |
| Fotos in `assets/images/` (`*.jpg`) | **Nicht GPL** – Pexels- bzw. Unsplash-Lizenz, Nachweise in `assets/images/LICENSE.md` | Pexels, Unsplash |
| Avatar `assets/images/avatar.svg` | GPL v2 oder neuer | eigene Grafik |

Die Stufen-Fotos auf der Startseite sind bewusst unpassende Platzhalter. Bitte durch eigene Fotos ersetzen – mit Einwilligung der abgebildeten Personen und Nutzungsrechten der Fotograf*innen, wie es der Corporate-Design-Leitfaden der DPSG verlangt.

## Autor

Eric Schümann – [schuemann.it](https://schuemann.it)
