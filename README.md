# TextTune AI

KI-gestützte Textoptimierung direkt im WordPress-Editor. Optimiere deine Beiträge mit einem Klick — unterstützt **OpenAI** und **Anthropic**.

**Ausführliche Dokumentation:** [TextTune AI Wiki](https://github.com/mrclksr2409/TextTune-AI/wiki)

---

## Funktionen

- **Ein-Klick-Optimierung** — Gesamten Beitragstext per KI optimieren
- **Block-Optimierung** (Gutenberg) — Einzelne Blöcke gezielt optimieren
- **Auswahl-Optimierung** (Classic Editor) — Nur markierten Text optimieren
- **Zwei KI-Provider** — OpenAI (GPT-4o, GPT-4o Mini, GPT-4 Turbo) und Anthropic (Claude Sonnet 4, Claude Haiku 4.5)
- **Prompts pro Inhaltstyp** — Eigener Prompt für Beiträge, Seiten und Custom Post Types
- **Verschlüsselte API-Keys** — AES-256-CBC Verschlüsselung in der Datenbank
- **Gutenberg + Classic Editor** — Funktioniert in beiden Editoren
- **Undo-Support** — Änderungen lassen sich mit Strg+Z / Cmd+Z rückgängig machen
- **KI-Zugriff (MCP)** — Alt-Texte und Textoptimierung über ein MCP-Plugin nutzen (WordPress 6.9+)
- **Beta-Updates** — Optional Updates vom Branch `beta` statt `main` beziehen (Einstellungen → Updates)

---

## Voraussetzungen

- WordPress **6.0** oder höher
- PHP **7.4** oder höher
- Ein API-Key von **OpenAI** oder **Anthropic**

Mitgelieferte Bibliotheken (in `lib/`, keine separate Installation nötig):

- **[Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker)** — Updates direkt aus GitHub
- **WP-Backend UI 1.0.2** — gemeinsames Admin-Designsystem aller Plugins (Seitenkopf, Tabs, Formulare, Buttons). Liefern mehrere Plugins eine Kopie mit, wird automatisch die neueste geladen.

---

## Installation

### Manuelle Installation

1. Lade das gesamte Repository als ZIP-Datei herunter oder klone es:
   ```
   git clone https://github.com/mrclksr2409/TextTune-AI.git
   ```
2. Kopiere den Ordner `TextTune-AI` in dein WordPress Plugin-Verzeichnis:
   ```
   wp-content/plugins/TextTune-AI/
   ```
3. Gehe im WordPress-Admin zu **Plugins → Installierte Plugins**
4. Suche **TextTune AI** und klicke auf **Aktivieren**

### Upload via WordPress-Admin

1. Lade das Repository als ZIP-Datei herunter
2. Gehe zu **Plugins → Installieren → Plugin hochladen**
3. Wähle die ZIP-Datei aus und klicke auf **Jetzt installieren**
4. Klicke auf **Plugin aktivieren**

---

## Einrichtung

Nach der Aktivierung muss das Plugin einmalig konfiguriert werden.

### 1. Einstellungsseite öffnen

Navigiere zu **Einstellungen → TextTune AI** im WordPress-Admin-Menü.

### 2. KI-Provider wählen

Wähle deinen bevorzugten KI-Provider:

| Provider | Beschreibung | API-Key beantragen |
|----------|-------------|-------------------|
| **OpenAI** | GPT-4o, GPT-4o Mini, GPT-4 Turbo | https://platform.openai.com/api-keys |
| **Anthropic** | Claude Sonnet 4, Claude Haiku 4.5 | https://console.anthropic.com/settings/keys |

### 3. API-Schlüssel eingeben

Gib deinen API-Schlüssel in das Passwort-Feld ein. Der Schlüssel wird **verschlüsselt** in der Datenbank gespeichert und ist im Klartext nicht einsehbar.

> **Hinweis:** Wenn du den Schlüssel ändern möchtest, gib einfach einen neuen ein. Lässt du das Feld leer, bleibt der bestehende Schlüssel erhalten.

### 4. Modell auswählen

Wähle das KI-Modell aus dem Dropdown. Die verfügbaren Modelle ändern sich je nach gewähltem Provider:

**OpenAI:**
| Modell | Beschreibung |
|--------|-------------|
| GPT-4o | Flaggschiff-Modell, beste Qualität |
| GPT-4o Mini | Schneller und günstiger, gute Qualität |
| GPT-4 Turbo | Schnelle Variante von GPT-4 |

**Anthropic:**
| Modell | Beschreibung |
|--------|-------------|
| Claude Sonnet 4 | Ausgewogen zwischen Geschwindigkeit und Qualität |
| Claude Haiku 4.5 | Schnellstes Modell, ideal für kurze Texte |

### 5. Prompts pro Inhaltstyp konfigurieren

Für jeden registrierten öffentlichen Inhaltstyp (z. B. „Beiträge", „Seiten") gibt es ein eigenes Textarea-Feld. Hier definierst du die Anweisung, die an die KI gesendet wird.

**Standard-Prompt (vorkonfiguriert):**
```
Optimiere den folgenden Text. Verbessere Grammatik, Stil und Lesbarkeit.
Behalte den Inhalt, die Bedeutung und die HTML-Formatierung bei.
Gib nur den optimierten Text zurück, ohne zusätzliche Erklärungen.
```

**Beispiele für eigene Prompts:**

Für einen Blog:
```
Optimiere den folgenden Blogbeitrag. Mache ihn lebendiger und
ansprechender für die Leser. Verwende eine lockere, persönliche
Schreibweise. Behalte die HTML-Formatierung bei.
```

Für eine Unternehmensseite:
```
Optimiere den folgenden Text für eine professionelle Unternehmenswebsite.
Verwende eine formelle, vertrauenswürdige Sprache. Achte auf klare
Strukturierung und Lesbarkeit. Behalte die HTML-Formatierung bei.
```

Für ein Produkt (WooCommerce):
```
Optimiere die folgende Produktbeschreibung. Hebe Vorteile hervor,
verwende überzeugende Sprache und sorge für eine klare Struktur.
Behalte die HTML-Formatierung bei.
```

### 6. Einstellungen speichern

Klicke auf **Einstellungen speichern**. Die Konfiguration wird sofort wirksam.

---

## Nutzung

### Im Gutenberg Block-Editor

#### Gesamten Beitrag optimieren

1. Öffne einen Beitrag oder eine Seite im Block-Editor
2. Klicke oben rechts auf das **Drei-Punkte-Menü** (⋮)
3. Wähle **„Text optimieren (TextTune AI)"** (Zauberstab-Icon)
4. Warte, bis die Optimierung abgeschlossen ist (Ladebalken wird angezeigt)
5. Der gesamte Inhalt wird durch die optimierte Version ersetzt
6. Eine Erfolgsmeldung erscheint unten im Editor

#### Einzelnen Block optimieren

1. Klicke auf den Block, den du optimieren möchtest (z. B. einen Absatz, eine Überschrift)
2. In der Block-Toolbar erscheint der **Zauberstab-Button** (TextTune AI)
3. Klicke darauf — nur dieser Block wird optimiert
4. Die restlichen Blöcke bleiben unverändert

**Unterstützte Block-Typen:**
- Absatz (Paragraph)
- Überschrift (Heading)
- Liste (List)
- Zitat (Quote)
- Hervorgehobenes Zitat (Pullquote)
- Vers (Verse)
- Vorformatiert (Preformatted)

### Im Classic Editor

#### Gesamten Text optimieren

1. Öffne einen Beitrag im Classic Editor
2. Suche den **Zauberstab-Button „TextTune AI"** in der zweiten Toolbar-Zeile
3. Klicke auf den Button — ein Dropdown-Menü öffnet sich
4. Wähle **„Gesamten Text optimieren"**
5. Der gesamte Editor-Inhalt wird durch die optimierte Version ersetzt

#### Ausgewählten Text optimieren

1. Markiere den Text, den du optimieren möchtest
2. Klicke auf den **TextTune AI**-Button in der Toolbar
3. Wähle **„Auswahl optimieren"**
4. Nur der markierte Bereich wird durch die optimierte Version ersetzt

> **Tipp:** Falls die zweite Toolbar-Zeile nicht sichtbar ist, klicke auf den Button „Werkzeugleiste umschalten" (⌄) in der ersten Zeile.

---

## Rückgängig machen

Alle Optimierungen können rückgängig gemacht werden:

- **Gutenberg:** `Strg+Z` (Windows) oder `Cmd+Z` (Mac) drücken
- **Classic Editor:** `Strg+Z` (Windows) oder `Cmd+Z` (Mac) drücken oder den Rückgängig-Button in der Toolbar verwenden

---

## Fehlerbehebung

### „Kein API-Schlüssel konfiguriert"
Gehe zu **Einstellungen → TextTune AI** und gib deinen API-Schlüssel ein.

### „OpenAI/Anthropic API Fehler (401)"
Der API-Schlüssel ist ungültig oder abgelaufen. Erstelle einen neuen Schlüssel beim jeweiligen Provider.

### „OpenAI/Anthropic API Fehler (429)"
Du hast das Rate-Limit deines API-Plans erreicht. Warte einige Sekunden und versuche es erneut, oder upgrade deinen API-Plan.

### „OpenAI/Anthropic API Fehler (500/502/503)"
Der KI-Dienst ist vorübergehend nicht erreichbar. Versuche es in einigen Minuten erneut.

### „Anfrage fehlgeschlagen"
Es gibt ein Netzwerkproblem zwischen deinem Server und der KI-API. Prüfe, ob dein Server ausgehende HTTPS-Verbindungen erlaubt (Port 443).

### Der Button erscheint nicht im Editor
- Stelle sicher, dass das Plugin aktiviert ist (**Plugins → Installierte Plugins**)
- **Classic Editor:** Prüfe, ob die zweite Toolbar-Zeile eingeblendet ist
- **Gutenberg:** Prüfe, ob du das Drei-Punkte-Menü (⋮) oben rechts geöffnet hast
- Leere den Browser-Cache und lade die Seite neu

### Warnung „OpenSSL ist nicht verfügbar"
Dein Server hat die PHP OpenSSL-Extension nicht installiert. Der API-Schlüssel wird nur Base64-kodiert gespeichert (weniger sicher). Bitte deinen Hoster, OpenSSL zu aktivieren.

---

## Für Entwickler

### Hooks und Filter

Das Plugin bietet mehrere Hooks für Erweiterungen:

```php
// Inhalt vor dem Senden an die KI anpassen.
add_filter( 'texttune_ai_pre_optimize_content', function( $content, $post_type ) {
    // $content ändern...
    return $content;
}, 10, 2 );

// Prompt vor dem Senden anpassen.
add_filter( 'texttune_ai_prompt', function( $prompt, $post_type ) {
    // $prompt ändern...
    return $prompt;
}, 10, 2 );

// KI-Antwort vor der Rückgabe an den Editor anpassen.
add_filter( 'texttune_ai_post_optimize_content', function( $result, $original_content, $post_type ) {
    // $result ändern...
    return $result;
}, 10, 3 );

// Aktion nach erfolgreicher Optimierung (z. B. für Logging).
add_action( 'texttune_ai_optimized', function( $result, $original_content, $post_type ) {
    // Logging, Analytics, etc.
}, 10, 3 );
```

### REST API Endpoint

```
POST /wp-json/texttune/v1/optimize

Header:  X-WP-Nonce: <nonce>
Body:    { "content": "<html>", "post_type": "post" }
Antwort: { "success": true, "content": "<optimized html>" }
```

Erfordert die WordPress-Berechtigung `edit_posts`.

---

## KI-Zugriff (MCP)

Ab WordPress 6.9 meldet TextTune AI seine Funktionen bei der Abilities API an. Ein MCP-Plugin wie [Easy MCP AI](https://docs.easymcpai.com/) stellt sie dann einer KI wie Claude zur Verfügung. TextTune AI selbst öffnet keinen zusätzlichen Zugang zur Website.

| Ability | Zweck | Zugriff |
|---|---|---|
| `texttune/status-get` | Anbieter, Modelle, Prompts und ob ein API-Schlüssel hinterlegt ist (nur ja/nein) | Lesen |
| `texttune/images-query` | Bilder der Mediathek auflisten, standardmäßig nur solche ohne Alt-Text | Lesen |
| `texttune/image-analyze` | Vorschläge für Alt-Text, Titel, Beschriftung und Beschreibung, auf Wunsch gleich speichern | **Kostenpflichtig** |
| `texttune/image-update` | Vorschläge oder eigene Texte am Bild speichern | Schreiben |
| `texttune/text-optimize` | Text mit dem Prompt eines Inhaltstyps optimieren, speichert nichts | **Kostenpflichtig** |

- **Kosten und Datenschutz:** Jeder Aufruf der kostenpflichtigen Funktionen ist eine Anfrage über deinen API-Schlüssel und sendet das Bild samt Dateiname bzw. den Text an OpenAI oder Anthropic.
- **Vorhandene Texte bleiben erhalten:** Befüllte Felder werden nur ersetzt, wenn die KI sie ausdrücklich zum Überschreiben angibt. Der alte Wert lässt sich dann nicht wiederherstellen.
- **Rechte:** wie im Backend – `manage_options` für den Status, `upload_files` für Bilder (Analysieren und Speichern zusätzlich mit Bearbeitungsrecht für das Bild), `edit_posts` für Texte.
- Der API-Schlüssel wird nie ausgegeben und kann hierüber nicht geändert werden.

In Easy MCP AI schaltest du die Funktionen unter **Easy MCP AI → Tools** ein und aus; standardmäßig sind nur die beiden Lesefunktionen automatisch an.

---

## Dateistruktur

```
TextTune-AI/
├── texttune-ai.php                      # Haupt-Plugin-Datei
├── uninstall.php                        # Aufräumen bei Deinstallation
├── includes/
│   ├── class-texttune-activator.php     # Plugin-Aktivierung
│   ├── class-texttune-encryption.php    # API-Key-Verschlüsselung
│   ├── class-texttune-settings.php      # Einstellungsseite
│   ├── class-texttune-rest-api.php      # REST API Endpoint
│   ├── class-texttune-abilities.php     # KI-Zugriff (Abilities API)
│   ├── class-texttune-openai.php        # OpenAI Client
│   └── class-texttune-anthropic.php     # Anthropic Client
├── assets/
│   ├── js/
│   │   ├── texttune-editor.js           # Gutenberg-Integration
│   │   ├── texttune-classic-editor.js   # Classic Editor-Integration
│   │   └── texttune-admin.js            # Einstellungsseite JS
│   └── css/
│       └── texttune-media.css           # Mediathek-Integration Styles
├── lib/
│   ├── plugin-update-checker/           # Updates über GitHub (gebündelt)
│   └── wp-backend-ui/                   # Admin-Designsystem WP-Backend UI (gebündelt, nicht ändern)
└── languages/                           # Übersetzungsdateien
```

---

## Lizenz

GPL-2.0-or-later — [Lizenztext](https://www.gnu.org/licenses/gpl-2.0.html)

## Changelog

### 1.3.0 — 2026-12-29
- Neu: KI-Zugriff (MCP) — Bilder ohne Alt-Text finden, Bilder analysieren, Bild-Metadaten speichern und Texte optimieren über die WordPress Abilities API (ab WordPress 6.9), z. B. mit einem MCP-Plugin.
- Behoben: Wird die Antwort der KI wegen Überlänge abgeschnitten, erscheint eine Fehlermeldung, statt den Text durch die unvollständige Fassung zu ersetzen.
- Behoben: Backslashes in Alt-Text, Titel, Beschriftung und Beschreibung gehen beim Speichern der Bildanalyse nicht mehr verloren.

### 1.2.2 — 2026-11-08
- Geändert: Plugin Update Checker auf v6.0 aktualisiert.

### 1.2.1 — 2026-10-10
- Added: "Wiki" link in the plugin row on the Plugins screen.
- Changed: Author URI points to the GitHub profile.

### 1.2.0 — 2026-10-09
- Added: beta update channel — new option *Einstellungen → Updates → Beta-Updates*. When enabled, the updater loads updates from the `beta` branch instead of `main`.
- Changed: switching the update channel clears the cached update state, so the next update check uses the selected branch immediately.

### 1.1.0 — 2026-10-09
- Changed: unified admin design — the settings page now uses the bundled shared design system WP-Backend UI 1.0.2 (`lib/wp-backend-ui/`): page header with icon and version, modern tabs, settings rendered as cards, restyled inputs and buttons.
- Changed: tab switching (Einstellungen / Prompts / Bilderkennung) and the API key reveal button are handled by WP-Backend UI (`data-wpb-tabs`, `data-wpb-reveal`); after saving, the page still returns to the active tab.
- Changed: media library styles use the shared `--wpb-*` design tokens with the previous WordPress colors as fallback.
- Removed: `assets/css/texttune-admin.css` (fully covered by WP-Backend UI).

### 1.0.5 — 2026-10-03
- Changed: updates now come straight from the `main` branch; GitHub releases and tags are ignored.
- Changed: bundled Plugin Update Checker updated to v5.7.
