# D2 Dreamcast Photo Gallery

🌐 [English version](README.en.md)

Amatorskie narzędzie webowe do wyodrębniania i archiwizowania zdjęć zapisanych w plikach **VMS/VMI** z karty pamięci VMU gry **D2** na SEGA Dreamcast (Kenji Eno / WARP, 1999). Projekt PROMA Studio / SEGA-SKY.

🔗 Oryginalne wydanie: [segasky.itch.io/d2-save-file-photo-gallery](https://segasky.itch.io/d2-save-file-photo-gallery)

![Zrzut ekranu archiwum zdjęć](docs/screenshot.png)

## Co to robi

D2 to kultowy survival-horror RPG, w którym gracz może robić zdjęcia aparatem w grze — zapisują się one jako obraz JPEG osadzony wewnątrz pliku zapisu **VMS**, a plik **VMI** (indeks VMU) niesie powiązane metadane. Ta aplikacja:

- przyjmuje wgrany plik `.vms` (i opcjonalnie towarzyszący `.vmi`),
- wyszukuje w surowych bajtach VMS nagłówek i stopkę JPEG (`FFD8` … `FFD9`) i wycina osadzony obraz,
- parsuje plik VMI (opis, datę utworzenia) jeśli jest dostępny lub automatycznie dopasowuje go po nazwie pliku,
- zapisuje zdjęcie wraz z miniaturą (GD) i metadanymi w prostej bazie JSON (`gallery_data.json`),
- wyświetla publiczne archiwum: filtrowanie po użytkowniku, polubienia (po IP), awatar z Gravatara, przełącznik PL/EN,
- działa bez emulatora — cała ekstrakcja dzieje się po stronie serwera w PHP.

## Stos technologiczny

- **PHP** (klasa `DreamcastGallery` w `index.php`) — logika uploadu, parsowania VMS/VMI, miniaturek (rozszerzenie GD) i prostej "bazy danych" w pliku JSON
- Vanilla **JS** (modal/lightbox do powiększania zdjęć, podgląd przed uploadem)
- Statyczny **CSS** w jednym pliku (motyw retro/horror nawiązujący do klimatu gry)
- Tłumaczenia PL/EN wbudowane w tablicę w PHP (`?lang=en` / `?lang=pl`)

## Struktura repozytorium

```
.
├── index.php           # cała aplikacja: logika + widok
├── gallery_data.json   # "baza" archiwum — w repo znajdują się TYLKO dane przykładowe
├── uploads/            # tu trafiają surowe wgrane pliki .vms/.vmi (puste w repo)
├── gallery/            # tu trafiają wyodrębnione zdjęcia + miniatury (puste w repo)
└── LICENSE
```

> **Uwaga:** w oryginalnym archiwum `.zip` plik `index.html` był bajt-w-bajt identyczną kopią pliku PHP (prawdopodobnie przypadkowa kopia zapasowa) — w tym repo został pominięty, żeby uniknąć dwóch rozjeżdżających się kopii tego samego kodu.

## Uruchomienie lokalnie

Wymagania: PHP 7+ z rozszerzeniem **GD** (do generowania miniatur).

```bash
php -S localhost:8000
```

Następnie otwórz `http://localhost:8000/index.php`. Katalogi `uploads/` i `gallery/` muszą być zapisywalne przez serwer (aplikacja tworzy je sama, jeśli nie istnieją).

## Znane ograniczenia / pomysły na rozwój

- Baza danych to płaski plik JSON — przy większej liczbie wpisów warto rozważyć SQLite.
- Upload nie jest w żaden sposób moderowany ani skanowany pod kątem złośliwej zawartości poza sprawdzeniem rozszerzenia pliku.
- Polubienia liczone są po adresie IP — nie są trwałe między zmianami adresu użytkownika.

## Dane w `gallery_data.json`

Oryginalny plik bazy zawiera informacje osób korzystających z archiwum na żywo. **Nie trafiły one do tego repozytorium** — plik `gallery_data.json` zawiera wyłącznie jeden przykładowy, fikcyjny wpis pokazujący strukturę danych. Jeśli wdrażasz tę aplikację na własnym serwerze, plik ten zacznie się wypełniać prawdziwymi zgłoszeniami i nie powinien być publicznie commitowany z realnymi danymi.

## Licencja

MIT — zobacz [LICENSE](LICENSE).
