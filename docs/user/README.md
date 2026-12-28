# Instrukcja Formaku / User guide

## Uruchomienie

Zainstaluj starter według [instrukcji uruchomienia](../../README.md#run-locally). Utwórz administratora komendą `formaku:admin` i ustaw hasło o długości co najmniej 12 znaków. Na świeżej instalacji `formaku:demo` tworzy przykładowe kolekcje i publikuje stronę `/p/start`. Do panelu `/formaku` zaloguj się na własne konto administratora.

Od wydania `0.1.0-alpha.82` panel pokazuje menu i pulpit, gdy wczyta Twoje kolekcje i uprawnienia. Do tego czasu widzisz komunikat **Wczytywanie panelu…**. Jeśli pojawi się **Nie udało się wczytać panelu**, kliknij **Spróbuj ponownie**. Gdy błąd wraca, przekaż administratorowi treść komunikatu.

## Praca

Od wersji `0.1.0-alpha.16` wybierz **Polski** lub **English** w polu języka w nagłówku panelu. Przeglądarka zapamięta wybór. Treści, nazwy kolekcji i własne etykiety pól zachowają swój język.

Od następnego wydania po `0.1.0-alpha.85` ten sam wybór jest na stronach logowania, rejestracji i zmiany hasła. Kliknij **English** lub **Polski** obok nagłówka formularza. Panel otworzy się w tym samym języku, a zmiana języka w panelu obejmie też stronę logowania. Portal klienta jest nadal po polsku.

Od wydania `0.1.0-alpha.85` **Przegląd** pokazuje ostatnio zmieniane rekordy i to, co czeka w kolekcjach: nowe zgłoszenia, nowsze szkice, strony nieopublikowane i zaplanowane. Trzy kreski przy rekordzie oznaczają jego postęp. Pierwsza to początek, trzy pełne to publikacja albo ostatni stan procesu. Kolor miedziany oznacza, że coś czeka na Ciebie.

W tym samym wydaniu panel ma wyszukiwarkę. Naciśnij **⌘K** (w systemach Windows i Linux **Ctrl K**), aby znaleźć ekran, kolekcję albo rekord lub dodać nowy rekord. W edytorze **⌘S** lub **Ctrl S** zapisuje szkic. Ikona księżyca w nagłówku włącza ciemny motyw panelu, a przeglądarka zapamięta wybór. Motyw opublikowanej witryny ustawiasz osobno w **Ustawieniach**. Na telefonie menu otwiera przycisk w lewym górnym rogu.

Wybierz kolekcję i dodaj rekord. Zapis tworzy nową rewizję. W treściach poprzednia publikacja pozostaje widoczna do użycia „Opublikuj treść”. Podgląd wymaga uprawnień panelu. Historia pozwala przywrócić rewizję do szkicu. Konflikt zapisu wymaga ponownego pobrania i porównania zmian.

Przycisk **Dodaj rekord** i wybór kolekcji w podglądzie AI uwzględniają uprawnienia do tworzenia rekordu oraz do zapisu wszystkich pól wymaganych przez kolekcję.

Od wersji `0.1.0-alpha.5` po zapisaniu szkicu wybierz **Pokaż podgląd**, aby zobaczyć stronę w panelu. Przełącz szerokość między komputerem (1280 px), tabletem (768 px) i telefonem (390 px). Podgląd korzysta z ostatniego zapisanego szkicu, w tym z jego metadanych SEO. Możesz go też otworzyć w nowej karcie.

Od wydania `0.1.0-alpha.85` nową sekcję strony wybierasz z kafelków **Dodaj sekcję**. Strzałka w nagłówku sekcji zwija ją, a **Zwiń wszystkie** ułatwia zmianę kolejności na długiej stronie. Przy nowej stronie panel proponuje adres URL na podstawie tytułu. Możesz go zmienić przed zapisem.

### Kontenery i kolumny

Od wersji `0.1.0-alpha.6` dodaj blok kontenera lub kolumn, a następnie wybierz typ bloku wewnątrz układu. Przyciski przy bloku zmieniają jego kolejność w tym samym układzie albo go usuwają. Kontener może układać treść pionowo, a kolumny mieszczą dwa lub trzy bloki obok siebie przy odpowiedniej szerokości. Na węższej przestrzeni liczba kolumn maleje. Starsze układy bez ustawienia zachowują układ automatyczny.

Kliknij **Powiel blok**, aby dodać kopię bezpośrednio za wybranym blokiem. Możesz powielać bloki na głównym poziomie i wewnątrz układu. Kopia kontenera lub kolumn zawiera wszystkie bloki wewnętrzne. Zmiany w kopii nie modyfikują oryginału, a oba bloki obrazu korzystają z tego samego pliku w bibliotece. Zapisz szkic i sprawdź podgląd przed publikacją.

Kliknij **Przenieś blok** i wybierz **Poziom strony**, kontener albo kolumny. Blok trafia na koniec wybranej listy razem z zawartością. Okno pokazuje tylko miejsca, które mogą go przyjąć. Po przeniesieniu możesz zmienić kolejność w nowej liście, zapisać szkic i sprawdzić podgląd.

Aby przywrócić ostatni usunięty blok, kliknij **Cofnij usunięcie bloku** obok nagłówka **Sekcje strony**. Blok wróci z zawartością i odwołaniami do mediów. Polecenie działa także po zapisie automatycznym, dopóki edytujesz ten szkic. Zapisz i opublikuj szkic, aby przywrócony blok był widoczny publicznie.

Od wersji `0.1.0-alpha.27` jeśli zmienisz zapisany szkic w trakcie odświeżania panelu po publikacji, zapis automatyczny poczeka na zakończenie odświeżania. Nowa zmiana pozostanie w szkicu do kolejnej publikacji.

Zapisz szkic, wybierz **Data publikacji** i kliknij **Zaplanuj publikację**. Panel pokazuje zapisany termin w strefie czasowej przeglądarki. Kliknij **Anuluj zaplanowaną publikację**, aby usunąć termin i zachować szkic. Zapis kolejnej rewizji usuwa poprzedni termin. Na liście treści w polu **Filtr publikacji** wybierz **Zaplanowane**, aby zobaczyć terminy od najwcześniejszego, łącznie z zaległymi. Po powrocie ze szkicu lista zachowuje filtr i stronę. Zaplanowane publikacje wymagają działającego schedulera. Lokalnie uruchom go poleceniem `php artisan schedule:work` w katalogu startera. Jeśli instalujesz Formaku przez Composer, [dodaj komendę do schedulera aplikacji](../developer/README.pl.md#włącz-zaplanowaną-publikację-w-aplikacji-laravel).

W kolekcji treści użyj pola **Filtr publikacji**, aby znaleźć rekordy **Nieopublikowane**, **Opublikowane** lub **Z nowszym szkicem**. Ostatnia opcja pokazuje opublikowane rekordy, których bieżący szkic zapisano po publikacji. Wiersz wyświetla wtedy odznaki **Opublikowano** i **Nowszy szkic**.

W otwartym opublikowanym rekordzie wybierz **Wycofaj publikację** i potwierdź. Potrzebujesz uprawnienia publikowania i zapisu rekordu. Strona znika z katalogu i mapy witryny, a zapisany szkic i historia zostają w panelu. Wycofanie anuluje zapisany termin publikacji. Aby przywrócić stronę, otwórz zapisany szkic i ponownie wybierz **Opublikuj treść**.

W edytorze treści otwórz **Historię wersji** i wybierz **Podgląd rewizji** przy zapisanej wersji. Otworzy się nowa karta, która wymaga dostępu do rekordu i uwzględnia aktualne uprawnienia do pól. Jeśli chcesz wczytać tę wersję jako szkic, użyj osobnej akcji **Przywróć do szkicu** po zapisaniu bieżących zmian.

Jeśli w trakcie edycji serwer zapisze nowszą wersję, panel wstrzyma zapis i zachowa lokalne zmiany. Kliknij **Pobierz moje zmiany**, aby pobrać lokalne wartości pól edytowalnych w JSON. Następnie wybierz **Wczytaj aktualny szkic**, potwierdź odrzucenie lokalnej edycji i wprowadź potrzebne zmiany w aktualnej wersji.

Po otwarciu zapisanego rekordu adres panelu zawiera jego identyfikator. Użyj **Otwórz rekord w nowej karcie** albo skopiuj adres z przeglądarki. Adres otwiera ostatnio zapisany szkic i wymaga dostępu do rekordu.

Historia wersji pokazuje do 25 rewizji od najnowszej. Użyj **Następna strona**, by przejść do starszych wersji. Podgląd i przywracanie są dostępne na każdej stronie historii.

Wybierz **Porównaj ze szkicem** przy dowolnej rewizji. Panel pokazuje wartości zmienionych pól po obu stronach, zgodnie z aktualnymi uprawnieniami. Punktem odniesienia jest ostatni zapisany szkic. Edycje, których jeszcze nie zapisano, pozostają w formularzu.

Na liście rekordów wpisz fragment aktualnego tytułu lub nazwy i kliknij **Szukaj**. Wyszukiwanie obejmuje wszystkie strony listy i uwzględnia uprawnienia odczytu pól. Aby je wyczyścić, usuń frazę i ponownie kliknij **Szukaj**.

Na liście rekordów wybierz stan w polu **Filtr stanu**. Wybór pozostaje aktywny podczas zmiany stron i po powrocie z edytora. W kolekcjach treści możesz połączyć go z filtrem **Zaplanowane**. Wybierz **Wszystkie stany**, aby wyczyścić filtr stanu.

Od wersji `0.1.0-alpha.4` publikacja publicznej strony pod nowym adresem zapisuje przekierowanie 301 ze starego adresu. Przy kolejnej zmianie wcześniejsze adresy prowadzą bezpośrednio do bieżącej publikacji. Jeśli inna strona opublikuje się pod dawnym adresem, będzie tam wyświetlana jej treść. Ukrycie kolekcji wyłącza także przekierowania do jej stron.

### Wersje językowe stron

Od alpha.30 zapisz każdą wersję językową jako osobną stronę w tej samej publicznej kolekcji treści. W sekcji **Wersje językowe** wpisz **Język strony** (np. `pl` lub `en-GB`) i ten sam **Klucz grupy tłumaczeń** na obu stronach (np. `o-nas`). Wybierz **Zapisz powiązanie**. Potrzebujesz uprawnień do zapisu rekordu i publikowania.

Każda strona zachowuje osobny szkic i adres. Po opublikowaniu co najmniej dwóch stron z grupy pojawi się przełącznik języków, a kod HTML otrzyma odnośniki `hreflang`. Zmiana powiązania jest widoczna od razu na opublikowanych stronach. Aby odłączyć stronę, wyczyść oba pola i zapisz powiązanie.

### Powiązane rekordy

Od wersji `0.1.0-alpha.9` w polu relacji wybierz **Wybierz rekordy**. Zaznacz rekordy na dowolnej stronie wyników i kliknij **Zastosuj wybór**, a potem zapisz szkic. **Anuluj** lub Esc przywraca poprzedni wybór. Selektor pokazuje tylko rekordy, do których masz dostęp. Zamiast prywatnego tytułu lub nazwy pokazuje dostępną etykietę albo identyfikator. Jeśli utracisz dostęp do powiązanego rekordu, przed zapisem usuń to powiązanie albo odzyskaj dostęp.

## Biblioteka mediów

Od wersji `0.1.0-alpha.7` otwórz **Media**. Użyj przycisków **Poprzednia** i **Następna**, jeśli biblioteka ma więcej niż jedną stronę. Przy pliku wybierz **Edytuj metadane**, popraw nazwę lub tekst alternatywny i zapisz. Nazwa jest widoczna w bibliotece i używana przy pobieraniu. Adres pliku pozostaje ten sam. Tekst alternatywny publicznego obrazu zmienia się także na opublikowanych stronach, które używają tego obrazu. Edycja metadanych publicznego pliku wymaga prawa do publikacji.

Od wersji `0.1.0-alpha.8` dodaj blok **Obraz**, także wewnątrz kontenera lub kolumn, i kliknij **Wybierz obraz**. Wybierz plik po nazwie i miniaturze. Lista zawiera publiczne obrazy i ma do 30 pozycji na stronę. **Anuluj** lub klawisz Esc zamyka wybór bez zmiany obrazu. Uzupełnij **Podpis obrazu**, zapisz szkic i sprawdź podgląd.

Od wersji `0.1.0-alpha.10` w polu mediów rekordu wybierz **Wybierz plik**. Wskaż obraz lub PDF po nazwie i sprawdź oznaczenie **Publiczny** albo **Prywatny**. Biblioteka pokazuje do 30 plików na stronę. **Anuluj** lub Esc zachowuje bieżący wybór. Po wybraniu pliku zapisz szkic. Dostęp do pliku zależy od jego dotychczasowych uprawnień.

Od wersji `0.1.0-alpha.11` kliknij **Użycie pliku** przy pliku w bibliotece. Lista pokazuje dostępne rekordy, które odwołują się do pliku w polu mediów lub bloku obrazu. Oznaczenia **Szkic** i **Publikacja** wskazują bieżące rewizje. Okno pomija starsze rewizje z historii oraz prywatne tytuły i nazwy.

Od wersji `0.1.0-alpha.12` blok obrazu udostępnia mniejsze warianty WebP, jeśli zostały wygenerowane dla publicznego pliku. Przeglądarka dobiera wariant do miejsca na stronie. Adres oryginału, podpis i tekst alternatywny pozostają dostępne. Aby przetworzyć wcześniejsze pliki, użyj [instrukcji wdrożenia](../DEPLOYMENT.md#generate-variants-for-existing-public-images).

## Buduj

Utwórz kolekcję danych lub treści, nadaj stabilne klucze i dodaj pola. Dla procesu wskaż stany i dozwolone przejścia. Aktywacja tworzy panel listy i edycji. Usunięcie pola lub zmiana jego typu wymaga migracji przygotowanej w Laravel. Definicje można eksportować i importować w ustawieniach.

### Szablony stron

Administrator może zapisać układ z istniejącego szkicu. Zapisz szkic z co najmniej jedną sekcją, wpisz nazwę w sekcji **Szablony stron** i wybierz **Zapisz jako szablon**.

W tej samej kolekcji wybierz **Dodaj rekord**, a następnie **Pokaż szablony kolekcji**. Wybierz szablon i kliknij **Wstaw sekcje szablonu**. Uzupełnij tytuł i adres, dostosuj sekcje i zapisz szkic. Opublikuj stronę zwykłą akcją publikacji. Zmiany w kopii i usunięcie szablonu nie zmieniają innych szkiców ani stron.

### Menu i stopka

Od wersji `0.1.0-alpha.13` jako administrator otwórz **Ustawienia → Menu i stopka**. Dodaj, edytuj lub przestaw linki nagłówka i stopki. Adres może być ścieżką witryny, np. `/p/start`, albo pełnym adresem HTTP(S). Możesz też dodać zwykły tekst stopki. Zapis od razu aktualizuje wspólny układ witryny. Pusta lista ukrywa linki w danym miejscu.

Od wersji `0.1.0-alpha.14` w tym samym miejscu wybierz **Jasny** lub **Ciemny** w polu **Motyw witryny** i zapisz ustawienia. Motyw stosuje się do publicznych stron i podglądu szkicu. Od alpha.28 opcja **Zgodny z systemem** dopasowuje motyw do preferencji odwiedzającego.

Od alpha.29 w polu **Akcent kolorystyczny** wybierz **Formaku**, **Niebieski** albo **Śliwkowy**. Ustawienie zmienia kolory wyróżnień i przycisków na stronach publicznych oraz w podglądzie.

Od alpha.38 w sekcji **Marka witryny** wpisz **Nazwę witryny** i opcjonalnie wybierz logo z publicznych obrazów. Zapisz ustawienia, aby zmienić nagłówek stron publicznych i podglądu szkicu. Wyczyść nazwę i usuń przypisanie obrazu, aby przywrócić domyślny nagłówek Formaku.

### Pola prywatne na publicznych stronach

Od alpha.33 opcja **Prywatne** obejmuje także publiczną stronę, katalog i karty. Prywatne bloki pozostają w szkicu i podglądzie w panelu. Gdy tytuł jest prywatny, Formaku pokazuje publiczną nazwę lub fragment adresu. Widoczność samych plików ustawiasz osobno w bibliotece mediów.

Pole `slug` jest częścią publicznego adresu. W **Buduj → Edytuj model** odznacz przy nim **Prywatne**, jeśli adresy mają być publiczne. Aby zachować prywatne adresy, wyłącz **Publiczna kolekcja treści**. Po aktualizacji kolekcja z prywatnym polem `slug` będzie ukryta w witrynie do czasu zmiany konfiguracji. Jej rekordy i rewizje pozostają w bazie.

### Metadane SEO

Od wersji `0.1.0-alpha.3` otwórz **Buduj**, wybierz **Edytuj model** przy publicznej kolekcji treści i w sekcji **Metadane SEO** przypisz pola tekstowe do tytułu oraz opisu. Zapisz konfigurację. Redaktor może uzupełnić te pola w rekordzie, a publikacja udostępni wartości z opublikowanej rewizji. Pola prywatne są wykluczone z listy. Pusty tytuł korzysta z publicznego tytułu strony albo jej slugu, a pusty opis pomija znacznik opisu.

### Mapa witryny

Od wersji `0.1.0-alpha.3` starter udostępnia `/sitemap.xml` ze stroną główną i opublikowanymi stronami z publicznych kolekcji treści. Ustaw `APP_URL` na publiczny adres aplikacji, łącznie z podkatalogiem, jeśli go używasz. Przy większej liczbie stron mapa zwraca indeks części. Ustaw `FORMAKU_SITEMAP=false`, jeśli aplikacja ma własną mapę. W integracji samej paczki włącz `public_routes` i `sitemap` w konfiguracji Formaku.

## Rozszerzenia aplikacji

Od alpha.32 aplikacja Laravel może udostępnić w panelu własne zasoby i akcje. Otwórz **Rozszerzenia**, wybierz zasób, aby przejrzeć rekordy, lub wybierz akcję, uzupełnij pola i wybierz **Uruchom akcję**. Od wydania `0.1.0-alpha.83` zasób może mieć w kolumnie **Akcje** przyciski dla pojedynczego wiersza. Przycisk otwiera okno z danymi tego wiersza. Uzupełnij pola, jeśli akcja o nie pyta, i wybierz **Uruchom akcję**. Okno pokaże wynik, a lista odświeży się sama. Dostęp do każdej pozycji określa aplikacja gospodarza. Konfigurację opisuje [przewodnik integracji](../developer/README.pl.md#pokaż-zasoby-i-akcje-laravel-w-panelu).

### Uprawnienia do odczytu i zapisu pól

W **Buduj → Edytuj model → Uprawnienia pól** zaznacz **Ogranicz odczyt** albo **Ogranicz zapis**, a następnie wybierz role z katalogu albo wpisz klucze po przecinku. Włączone ograniczenie z pustą listą pozostawia dostęp osobom z uprawnieniem **Buduj**. Pole bez ograniczenia dziedziczy dostęp z kolekcji. Zapis wymaga także prawa do odczytu pola i edycji rekordu.

Odczyt można ograniczyć dla pól prywatnych innych niż `slug`. Pola niewidoczne znikają z edytora i historii, a pola dostępne tylko do odczytu pozostają widoczne. Zapis i przywrócenie wersji zachowują bieżące wartości pól, których użytkownik nie może zmienić.

Kolekcje z regułami pól są niedostępne dla sparowanego asystenta. Szablony wymagają prawa do zapisu bloków. Lista użycia pliku pomija kolekcję, jeśli użytkownik nie może odczytać któregoś pola przechowującego odnośniki do mediów. Dla kolekcji `requests` uprawnienia do zapisu tematu i opisu wpływają także na formularz portalu.

## Portale B2B dla agencji

1. W panelu z uprawnieniem **Buduj** otwórz **Portale B2B**. Wpisz brief oraz zatwierdzony opis usług. Wybierz edytowalny wzorzec albo skonfigurowany model OpenAI lub Gemini. Wzorzec jest stałym przykładem, który redagujesz samodzielnie. Przy generowaniu modelem CMS wysyła brief i materiały do wybranego dostawcy.
2. Sprawdź strony, pola i kolejność stanów. Uzupełnij fakty z klientem, zapisz poprawki i obejrzyj podgląd. Rozwiń elementy w **Zmiany po aktywacji**, aby porównać je z bieżącą konfiguracją. **Aktywuj formularz i zapisz szkice stron** włącza konfigurację zgłoszeń w tej instalacji. Każdą stronę możesz potem otworzyć w edytorze i opublikować osobno.
3. Klient otwiera formularz ze strony usługowej i po zalogowaniu składa zapytanie. Handlowiec w kolekcji zgłoszeń zmienia stan i przypisanie. Wpisuje odpowiedź, zapisuje szkic i wybiera **Udostępnij zapisaną odpowiedź klientowi**. Notatka wewnętrzna służy personelowi.
4. **Sprawdź portal** ocenia formularz i zapisane strony. Wynik przeglądarkowy dotyczy konkretnej konfiguracji. Na instalacji odbiorowej z kodem startera i bazą testową można dodatkowo uruchomić próbę z dwoma kontami klientów i pracownikiem. Aktualizacja strony albo konfiguracji wymaga nowej próby.
5. W **Pakiety wdrożeniowe** wybierz wersję i eksportuj plik JSON. Na drugiej instalacji wczytaj plik, wpisz nazwę firmy i opis usług, porównaj zmiany i zastosuj pakiet. Konta, zapytania i klucze dostawców pozostają w instalacji źródłowej. Kolejną aktualizację oznacz wyższym numerem. Po jej cofnięciu sprawdź portal ponownie.

## Portal

Po włączeniu rejestracji użytkownik tworzy konto klienta i potwierdza e-mail. Klient składa zgłoszenie w `/portal` i widzi własne zgłoszenia. Personel obsługuje je w panelu i może przypisać zgłoszenie pracownikowi w trakcie zmiany statusu. Notatki prywatne nie trafiają do odpowiedzi klienta. Poczta wymaga skonfigurowanego transportu oraz działającej kolejki i schedulera.

W **Historii zgłoszeń** możesz podać dokładny numer zgłoszenia, wybrać stan i kliknąć **Filtruj**. Filtry działają razem i obowiązują na kolejnych stronach. Przy wpisie widać temat, jeśli masz do niego dostęp. Wyczyść filtry, aby wrócić do pełnej historii własnych zgłoszeń.

W **Buduj → Edytuj model** otwórz kolekcję danych `requests` i zaznacz wybrane pola w sekcji **Pola portalu klienta**. Temat i opis są zawsze częścią formularza. Możesz dodać tekst, liczbę, datę, pole tak/nie lub listę wyboru. Zapisz model i otwórz `/portal` jako klient. Formularz uwzględnia wymagane pola i uprawnienia do zapisu. W szczegółach własnego zgłoszenia klient widzi zapisane wartości dostępne do odczytu.

W sekcji **Kolejność pól w formularzu** użyj **Przesuń w górę** lub **Przesuń w dół** przy wybranym polu, a następnie zapisz model. Temat i opis są na początku. Dodatkowe pola są wyświetlane w zapisanej kolejności w formularzu i szczegółach zgłoszenia, zgodnie z uprawnieniami.

W modelu `requests` włącz **Załączniki do zgłoszeń**. Wybierz maksymalną liczbę plików od 1 do 3, maksymalny rozmiar pliku od 1 do 5 MiB i co najmniej jeden typ spośród PDF, PNG i JPEG. Domyślnie dostępne są wszystkie trzy typy, do trzech plików i do 5 MiB na plik. Portal pokazuje wybrane limity w formularzu i stosuje je przy zapisie.

Pobieranie jest dostępne w szczegółach zgłoszenia dla właściciela i personelu zgodnie z dostępem do rekordu. Zmiana limitów dotyczy nowych plików. Wyłączenie opcji zamyka przesyłanie, a zapisane załączniki pozostają dostępne według uprawnień do zgłoszenia.

## AI

Administrator ustawia klucz i model na serwerze. W zakładce AI wybierz dostawcę i opisz stronę. Odśwież stan zadania po wykonaniu przez worker. Przy gotowym zadaniu wybierz **Sprawdź propozycję**. Wybierz kolekcję, w której możesz tworzyć strony, i sprawdź tytuł, adres URL (jeśli kolekcja go obsługuje) oraz kolejność i treść sekcji.

Podgląd wymienia wymagane pola dostępne do edycji, które pozostaną puste po zastosowaniu propozycji. Lista zmienia się wraz z wyborem kolekcji. Uzupełnij wskazane pola w edytorze przed zapisaniem szkicu.

Administrator może ustawić limit tokenów wyjściowych dla pojedynczego żądania przez `OPENAI_MAX_OUTPUT_TOKENS` lub `GEMINI_MAX_OUTPUT_TOKENS`. Domyślna wartość dla każdego dostawcy to 3000. Dozwolone są liczby całkowite od 16 do 3000. Po zmianie odśwież cache konfiguracji, jeśli go używasz, i zrestartuj procesy kolejki.

**Zastosuj jako nowy szkic** otwiera edytor z proponowaną treścią. **Zapisz szkic** dodaje rekord do kolekcji. Publikację uruchamiasz osobno z edytora. Klucze dostawców są przechowywane na serwerze.

## Asystent witryny od wersji 0.1.0-alpha.2

W istniejącej instalacji uruchom migracje przed użyciem asystenta. W menu panelu wybierz „Asystent witryny”, wskaż publiczną kolekcję treści bez pól prywatnych i relacji, a następnie pobierz adapter i wygeneruj kod. W katalogu pobranego adaptera uruchom polecenie pokazane w panelu i wpisz kod w terminalu. Po ponownym uruchomieniu Codexa możesz poprosić go o utworzenie lub edycję szkicu w tej kolekcji.

Kod parowania jest jednorazowy i wygasa po pięciu minutach. Dostęp asystenta wygasa po 30 dniach. Prawo do publikacji włączasz osobno podczas parowania. Asystent zgłasza konflikt przy próbie edycji strony z zaplanowaną publikacją. Cofnij połączenie w panelu, gdy przestajesz go używać lub przed zmianą roli użytkownika.

Od wersji `0.1.0-alpha.17` w innym kliencie MCP obsługującym stdio dopisz `--print-config` do polecenia parowania z panelu. Wpisz jednorazowy kod w terminalu i przenieś wygenerowany wpis `mcpServers` do konfiguracji klienta. Jeśli klient używa innego formatu, skopiuj z wpisu wartości `command` i `args`. Uruchom ponownie klienta. Token pozostaje w lokalnym pliku połączenia, a wygenerowany wpis zawiera ścieżkę do tego pliku.

Od wersji `0.1.0-alpha.17` z aktualnym adapterem możesz poprosić agenta o sprawdzenie pól kolekcji i walidację szkicu z wbudowanych bloków przed zapisem. Po zapisaniu otwórz podany przez agenta link do podglądu w przeglądarce, w której masz aktywną sesję Formaku.

Od wersji `0.1.0-alpha.20` pobierz nową kopię adaptera z panelu i uruchom `node formaku-assistant.mjs update ADRES_Z_PANELU` w katalogu pobranego pliku. Użyj adresu dotychczasowego połączenia. Uruchom ponownie klienta MCP. Jeśli połączenie wygasło lub zostało cofnięte, sparuj je ponownie poleceniem `setup`.

Gdy `formaku_connection` zwraca `can_compare_page`, poproś asystenta o porównanie zapisanego szkicu z bieżącą publikacją. `formaku_compare_page` zwraca zmienione pola, identyfikatory rewizji i wersję rekordu. Dla strony przed pierwszą publikacją pokazuje wartości ze szkicu. Jeśli zlecisz publikację, asystent może użyć tej wersji. Po konflikcie wersji trzeba ponownie przejrzeć zmiany.

Jeśli kolekcja ma zapisane szablony stron, agent może wybrać jeden z nich i użyć jego sekcji w nowym szkicu. Sekcje edytujesz dalej w szkicu.

Od wersji `0.1.0-alpha.18` agent może odczytać i ponownie użyć publiczne obrazy wskazane w aktualnie opublikowanych wersjach stron sparowanej kolekcji. Do bloku obrazu wstawia identyfikator wybranej grafiki. Walidacja i zapis odrzucają zbyt długie lub zbyt głęboko zagnieżdżone listy bloków.

> Przygotuj szkic strony oferty z szablonu „Oferta”. Dostosuj nagłówek, opis i przycisk kontaktu. Sprawdź dane przed zapisem, a potem podaj link do podglądu szkicu.

Jeżeli instalacja udostępnia publiczny katalog Commerce, agent może oprzeć treść strony na opublikowanych produktach. Katalog zwraca aktualne ceny i dostępność do odczytu. Sprawdzenie szkicu i zapis strony odbywają się w sparowanej kolekcji CMS.

Od wersji `0.1.0-alpha.19` agent odczytuje też warianty produktów, jeśli instalacja udostępnia katalog Commerce v2. Wynik obejmuje ich etykiety, SKU, ceny i dostępność. W poleceniu możesz wskazać etykietę lub SKU, żeby dopasować treść oferty do właściwego wariantu.

Od wersji `0.1.0-alpha.20`, jeśli sklep udostępnia publiczne kategorie, możesz poprosić o szkic oferty dla wybranej kategorii. Agent pobierze listę opublikowanych kategorii i zawęzi katalog wariantów do wskazanej pozycji.

Jeśli katalog Commerce zwraca publiczny adres karty produktu, poproś agenta o użycie go w przycisku na stronie ofertowej. Karta produktu otwiera się w tej samej witrynie.

## Wydania

Wskaż pełny SHA zatwierdzonego commita z gałęzi `main`. „Zbuduj wydanie” wysyła żądanie uruchomienia workflow w skonfigurowanym repozytorium GitHub. W wierszu wybranego wydania kliknij **Odśwież stan**, żeby odczytać stan jego budowy z GitHub Actions. Zarejestrowanie przebiegu może potrwać chwilę. Po udanej budowie otwórz konkretny przebieg i skopiuj digest obrazu z podsumowania. Wdrożenie obrazu po digescie odbywa się w osobnym workflow opisanym w [instrukcji wdrożenia](../DEPLOYMENT.md).

## English quick guide

Work: create and edit collection records; save a draft, inspect its preview and publish explicitly. Build: define stable field keys, relations and workflow transitions, then activate the configuration. AI produces proposals which can be applied as a new page draft. Under **Releases**, request a build, click **Refresh status** and open the matching GitHub Actions run for the image digest. Deployment is a separate workflow. Customer portal access is scoped to the signed-in owner.

Starting with `0.1.0-alpha.82`, the panel shows its menu and dashboard once it has loaded your collections and permissions. Until then you see **Loading the panel…**. If **Could not load the panel** appears, click **Try again**. If the error returns, pass the message to your administrator.

Starting with `0.1.0-alpha.85`, the **Overview** lists the records changed last and what waits in each collection: new requests, newer drafts, unpublished and scheduled pages. The three bars next to a record show its progress. One bar is the start, three full bars mean published or the last workflow state. Copper marks what waits for you.

The same release adds a search to the panel. Press **⌘K** (**Ctrl K** on Windows and Linux) to find a screen, a collection or a record, or to add a new record. In the editor **⌘S** or **Ctrl S** saves the draft. The moon icon in the header turns on the dark theme of the panel, and the browser remembers it. The theme of the published site is a separate setting. On a phone the menu opens from the button in the top left corner.

Choose a new page section from the **Add section** tiles. The arrow in a section header folds it, and **Collapse all** helps when you reorder a long page. For a new page the panel suggests the URL from the title. You can change it before saving.

**Add record** and the collection picker in AI proposal review require permission to create records and edit all required fields in that collection.

Administrators can set `OPENAI_MAX_OUTPUT_TOKENS` or `GEMINI_MAX_OUTPUT_TOKENS` to limit output tokens per proposal request. The default is 3000 for each provider. Use an integer from 16 to 3000. Rebuild the configuration cache if used and restart queue workers after changing the settings.

The proposal review lists the editable required fields that will stay empty when you apply the proposal. The list updates when you choose a collection. Fill those fields in the editor before saving the draft.

To schedule a saved draft, choose **Publication date** and select **Schedule publication**. The editor shows the saved time in your browser’s time zone. Use **Cancel scheduled publication** to remove the time and keep the draft. Saving another revision clears the earlier schedule. In the content list, open **Publication filter** and select **Scheduled** to see saved publication times, including overdue ones, in chronological order. Returning from the editor keeps the current filter and page. For the starter, keep its scheduler running to publish at the chosen time. For a Composer host, [register the scheduled publication command](../developer/README.md#enable-scheduled-publication-in-a-composer-host).

In the content list, use **Publication filter** to find **Unpublished**, **Published**, or **With newer draft**. The last option shows published records that have a later saved draft. The row displays both **Published** and **Newer draft**.

In an open published record, select **Unpublish** and confirm. You need permission to publish and edit the record. The page is removed from the catalog and sitemap, the scheduled publication is cancelled, and the saved draft and history remain in the panel. Open the saved draft and select **Publish content** to publish it again.

In the content editor, open **Revision history** and select **Preview revision** next to a saved version. The new tab requires record access and respects current field permissions. To load the version as the current draft, use **Restore to draft** after saving your current edits.

If a newer draft was saved while you were editing, the panel pauses saves and keeps your local edits. Select **Download my edits** to download the local values of editable fields as JSON. Choose **Load current draft**, confirm discarding the local form edits, then apply the changes you want to keep to the current version.

Opening a saved record adds its identifier to the panel address. Select **Open record in a new tab** or copy the address from your browser. The link opens the latest saved draft and requires record access.

Revision history shows up to 25 revisions per page, newest first. Use **Next page** to find older versions. Preview and restore actions are available on every history page.

In a collection's record list, enter part of the current title or name and select **Search**. Search covers all result pages and respects field read permissions. Clear the field and select **Search** again to reset.

In a collection's record list, choose a state in **Status filter**. The filter stays active when changing pages and returning from the editor. In content collections, it can be combined with **Scheduled**. Choose **All statuses** to clear the status filter.

In request history, enter an exact request number, choose a state and select **Filtruj** (Filter). Both filters apply together and stay active when you change pages. A result shows its subject if you have permission to read it. Clear the filters to return to the full list of your own requests.

To add fields to the customer request form, open the `requests` data collection in **Build → Edit model** and select the fields under **Customer portal fields**. The portal respects the model’s field requirements and customer permissions.

In **Form field order**, use **Move up** or **Move down** next to a selected field and save the model. Subject and Description appear first. The form and request details show the other fields in the saved order, subject to the customer's permissions.

Enable **Request attachments** in the same model to set a maximum of one to three files and one to five MiB per file. Select at least one of PDF, PNG and JPEG. The default allows all three types and up to three files of 5 MiB each. The request owner and staff with record access can download saved files from the request details. Changes to upload settings apply to new files.

Starting with `0.1.0-alpha.17`, for a stdio MCP client, append `--print-config` to the assistant pairing command shown in Formaku. Enter the one-time code in the terminal, copy the generated `mcpServers` entry or its `command` and `args` into the client configuration, and restart the client. The token stays in the local connection file.

Starting with `0.1.0-alpha.20`, download the new adapter from the panel and run `node formaku-assistant.mjs update ENDPOINT_FROM_PANEL` with the address of the existing connection. Restart the MCP client after running it. Pair again if the connection has expired or was revoked.

Starting with `0.1.0-alpha.9`, choose **Wybierz rekordy** (Choose records) for a relation field. Select records across pages, apply the selection, then save the draft. Cancel or press Escape to keep the previous selection. The picker lists records you can read and omits private titles and names. If you lose access to a linked record, remove the link or regain access before saving.

Starting with `0.1.0-alpha.5`, the editor shows the last saved draft, including its SEO metadata, in an embedded preview at desktop, tablet and phone widths. You can also open the preview in a new tab.

Starting with `0.1.0-alpha.6`, the editor supports adding, reordering and removing blocks within containers and columns. Containers can stack their children, and two- or three-column layouts adjust to available space. Existing layouts without a setting keep their automatic grid.

Starting with `0.1.0-alpha.7`, open **Media** to browse the library by page. Choose **Edytuj metadane** (Edit metadata) to update a filename or alternative text. The filename is used in the library and when downloading the file. The URL stays the same. Changes to a public image's alternative text also appear on published pages that use it. Editing public file metadata requires publishing permission.

Choose **Duplicate block** to insert a copy after the selected block at the same level. Duplicating a container or columns copies its nested blocks. You can edit the copy independently. Image blocks keep their existing media references. Save and preview the draft before publishing.

Choose **Move block** and select **Page level**, a container, or columns. The editor appends the block and its contents to the destination. The list shows only destinations that can accept the block. Reorder it in the destination as needed, then save and preview the draft.

Select **Undo block removal** next to **Page sections** to restore the last block you removed. It retains its contents and media references. You can undo after autosave while editing the same draft. Save and publish the draft to show the restored block publicly.

Starting with `0.1.0-alpha.27`, if you edit a saved draft while the panel refreshes after publication, autosave resumes when the refresh finishes. The edit stays in the draft until the next publication.

Starting with `0.1.0-alpha.8`, add an image block, including inside a container or columns, and choose **Wybierz obraz** (Choose image). Pick a public image by filename and thumbnail. Browse up to 30 images per page. Cancel or press Escape to keep the current selection. Enter a caption, save the draft and preview the page.

Starting with `0.1.0-alpha.16`, choose **Polski** or **English** in the panel header. The browser remembers the choice. Content, collection names, and custom field labels keep their original language.

Starting with the next release after `0.1.0-alpha.85`, the sign-in, registration and password pages offer the same choice. Select **English** or **Polski** next to the form heading. The panel opens in that language, and changing the language in the panel also changes the sign-in page. The customer portal is still in Polish.

Starting with `0.1.0-alpha.17`, a paired assistant can validate a draft made with built-in blocks before saving and return a link to its preview after saving. Open the link in a browser signed in to Formaku. The assistant can copy blocks from a template in the paired collection. When the installation exposes the public Commerce catalog, it can also read product names, current prices, and availability. Download the updated adapter from the panel to use the new tools.

When `formaku_connection` reports `can_compare_page`, ask the assistant to compare the saved draft with the current published revision. `formaku_compare_page` returns the changed fields, revision IDs and record version. For a page awaiting its first publication, it shows the draft values. If you request publication, the assistant can use that version. Review the changes again after a version conflict.

Starting with `0.1.0-alpha.18`, a paired assistant can reuse public images referenced by current published revisions in its collection. The selected media ID goes into an image block. Draft validation and saving reject block lists that exceed the renderer’s size or nesting limits.

Starting with `0.1.0-alpha.19`, if the installation exposes the Commerce v2 catalog, the assistant can read published variants, including their labels, SKUs, prices, and availability. Specify a variant label or SKU when drafting an offer for a particular variant. Installations with the v1 catalog continue to return products.

Starting with `0.1.0-alpha.20`, the assistant can list published categories and filter variants by category slug when the installation exposes the corresponding public Commerce endpoints.

Starting with `0.1.0-alpha.10`, use **Wybierz plik** (Choose file) in a record media field. Browse up to 30 files per page and choose an image or PDF by name and visibility. Cancel or press Escape to keep the current selection. Save the draft after selecting a file. File access follows the existing permissions.

Starting with `0.1.0-alpha.11`, choose **Użycie pliku** (File usage) next to a file in the library. The list shows records you can access that use the file in a media field or image block. Draft and Published labels refer to current revisions. Historical revisions and private titles or names are omitted.

Starting with `0.1.0-alpha.12`, image blocks can offer smaller WebP variants of public images. The original URL, caption and alternative text remain available. See the [deployment guide](../DEPLOYMENT.md#generate-variants-for-existing-public-images) to process existing files.

Administrators can save the blocks from an existing draft as a page template. Save a draft with at least one block, enter a name under **Szablony stron** (Page templates), and choose **Zapisz jako szablon** (Save as template).

In the same collection, choose **Dodaj rekord** (Add record) and **Pokaż szablony kolekcji** (Show collection templates). Select a template and choose **Wstaw sekcje szablonu** (Insert template blocks). Enter a new title and URL, adapt the copied blocks, and save the draft. Publish it with the usual publication action. Editing the copy or deleting the template leaves the other drafts and pages intact.

Starting with `0.1.0-alpha.13`, administrators can open **Ustawienia → Menu i stopka** (Settings → Menu and footer) to edit and reorder links and set plain footer text. Links accept site paths or absolute HTTP(S) URLs. Saving applies changes to the shared site layout.

Starting with `0.1.0-alpha.14`, choose **Jasny** (Light) or **Ciemny** (Dark) under **Motyw witryny** (Site theme) in the same settings. Saving applies the theme to public pages and draft previews. Starting with alpha.28, **Follow system** uses each visitor’s preferred color scheme.

Starting with alpha.29, choose **Formaku**, **Blue**, or **Plum** under **Color accent** to change the accent on public pages and in draft previews.

Starting with alpha.38, set the site name and choose an optional public image in **Site branding**. Clear both settings to restore the default Formaku header.

Starting with alpha.30, save each language as a separate page in the same public content collection. Open **Language versions**, enter the **Page language** (for example `pl` or `en-GB`) and use the same **Translation group key** on each page (for example `about`). Select **Save translation link**. You need permission to edit the record and publish pages. Once at least two linked pages are public, visitors can switch between them. Changes to the link take effect immediately on published pages. Clear both fields and save to unlink a page.

Starting with `0.1.0-alpha.3`, use **Build → Edit model → SEO metadata** on a public content collection to map optional title and description fields. Choose non-private text fields, fill them in the record and publish the revision to make the values public.

The starter serves published public pages at `/sitemap.xml`. Set `APP_URL` to the public base URL, including any subdirectory. Set `FORMAKU_SITEMAP=false` to use a host-managed sitemap. Package integrations can enable the sitemap with the `public_routes` and `sitemap` config options.

Starting with `0.1.0-alpha.4`, publishing a public page under a new URL creates a 301 redirect from its previous URL. Earlier URLs point straight to the current publication. An active publication takes precedence when an old URL is reused. Redirects are unavailable while the collection is private.

Starting with alpha.32, the **Extensions** section lists resources and actions enabled for you by the host Laravel application. Choose a resource to browse its rows or choose an action, enter its fields, and select **Run action**. Starting with `0.1.0-alpha.83`, a resource can offer buttons for a single row in its **Actions** column. A button opens a dialog with the values of that row. Enter the fields the action asks for and select **Run action**. The dialog shows the result, and the list refreshes. See the [integration guide](../developer/README.md#show-laravel-resources-and-actions-in-the-panel) for setup.

Starting with alpha.33, **Private** fields are filtered from public pages, catalogs and cards. Private page blocks remain available in the editor preview. Set file visibility separately in the media library. The URL slug is part of the public address. In **Build → Edit model**, clear **Private** for `slug` to make the addresses public, or turn off **Public content collection** to keep them private. The upgrade hides collections with private slugs until you review their configuration and preserves their drafts and revisions.

Under **Build → Edit model → Field permissions**, enable **Restrict reading** or **Restrict writing** and choose roles from the catalog or enter their keys separated by commas. An enabled restriction with an empty list permits only users with **Build** access. Fields inherit collection access where a restriction is off. A write requires field read access and record write access.

Read restrictions apply to private fields other than `slug`. The editor and history omit unreadable values. Read-only values remain visible. Saving and restoring a revision preserve current values the user cannot edit. Collections with field rules are unavailable to the paired assistant. Templates require permission to write page blocks. The file usage view omits a collection if the user cannot read one of its media-reference fields.

## Dostęp do kolekcji

W edycji modelu wybierz **Skonfiguruj dostęp ról**. Dodaj rolę z katalogu aplikacji albo wpisz własny klucz. Nowa reguła zaczyna od **Brak dostępu**. Ustaw zakres rekordów i prawo edycji. Pusta konfiguracja ogranicza dostęp do osób z uprawnieniem **Buduj**. Aby wrócić do dostępu domyślnego, wyłącz reguły kolekcji i zapisz model. Te same ograniczenia obejmują API, listy, podgląd, historię i relacje.

In **Build → Edit model**, configure collection access and add a role from the host catalog or enter its key. Each added rule starts at **No access**. Choose the record scope and write permission before saving. An empty rule set allows users with **Build** access. Turn off collection rules to restore default collection access.
