# KI-Zugriff (MCP)

Ab WordPress 6.9 meldet TextTune AI seine Funktionen bei der Abilities API an. Ein MCP-Plugin wie
[Easy MCP AI](https://docs.easymcpai.com/) stellt sie dann einer KI wie Claude zur Verfügung.
TextTune AI selbst öffnet keinen zusätzlichen Zugang zur Website.

| Ability | Zweck | Zugriff |
|---|---|---|
| `texttune/status-get` | Anbieter, Modelle, Prompts und ob ein API-Schlüssel hinterlegt ist (nur ja/nein) | Lesen |
| `texttune/images-query` | Bilder der Mediathek auflisten, standardmäßig nur solche ohne Alt-Text | Lesen |
| `texttune/image-analyze` | Vorschläge für Alt-Text, Titel, Beschriftung und Beschreibung, auf Wunsch gleich speichern | **Kostenpflichtig** |
| `texttune/image-update` | Vorschläge oder eigene Texte am Bild speichern | Schreiben |
| `texttune/text-optimize` | Text mit dem Prompt eines Inhaltstyps optimieren, speichert nichts | **Kostenpflichtig** |

## Kosten und Datenschutz

Jeder Aufruf von `image-analyze` und `text-optimize` ist eine Anfrage über deinen API-Schlüssel. Dabei
gehen das Bild samt Dateiname bzw. der Text an OpenAI oder Anthropic. Die anderen Funktionen rufen
keinen KI-Anbieter auf und kosten nichts.

Der API-Schlüssel wird nie ausgegeben und kann hierüber nicht geändert werden.

## Typischer Ablauf für fehlende Alt-Texte

1. „Welche Bilder haben keinen Alt-Text?“ – die KI listet sie auf.
2. „Analysiere die ersten fünf.“ – eine kostenpflichtige Anfrage pro Bild, noch wird nichts gespeichert.
3. „Übernimm die Alt-Texte.“ – die KI speichert genau diese Vorschläge, ohne erneute Analyse.

Befüllte Felder bleiben erhalten, solange die KI sie nicht ausdrücklich zum Überschreiben angibt. Der
alte Wert lässt sich dann nicht wiederherstellen. Der Titel ist meist schon mit dem Dateinamen befüllt.

## Grenzen

- Analysiert werden JPEG, PNG, GIF und WebP. Andere Bilder, z. B. SVG, erscheinen in der Liste, ihr
  Alt-Text lässt sich nur mit eigenem Text setzen.
- Ein leerer Alt-Text kann bei rein dekorativen Bildern Absicht sein.
- Texte zum Optimieren dürfen höchstens 20.000 Zeichen lang sein.

## Einschalten

Unter **Easy MCP AI → Tools** werden die Funktionen ein- und ausgeschaltet. In der Standardeinstellung
sind nur die beiden Lesefunktionen automatisch an.

Erscheinen die neuen Funktionen nicht im laufenden Chat, einen neuen Chat beginnen.

## Rechte

Es gelten dieselben Rechte wie im Backend: Den Status lesen Administratoren, Bilder auflisten darf jeder
mit `upload_files`, analysieren und ändern nur mit Bearbeitungsrecht für das Bild. Für Texte genügt
`edit_posts`.
