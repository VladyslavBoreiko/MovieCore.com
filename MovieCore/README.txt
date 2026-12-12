README — Movie Core Project

================================================================
DANE LOGOWANIA
================================================================

Administrator:
  Email:  admin@gmail.com
  Haslo:  223344

Uzytkownik testowy (Vlad):
  Email:  Vlad@gmail.com
  Haslo:  223344

================================================================
IMPORT BAZY DANYCH
================================================================

Zaimportuj jeden plik SQL:
  movie.sql  —  tworzy baze danych, wszystkie tabele i dane testowe

Jak zaimportowac:
  1. Otworz phpMyAdmin (http://localhost/phpmyadmin)
  2. Kliknij "Nowa" i utworz baze danych o nazwie: movie_project_db
  3. Wejdz do tej bazy i kliknij zakladke "Importuj"
  4. Wybierz plik movie.sql i kliknij "Wykonaj"

================================================================
KONFIGURACJA BAZY
================================================================

Przed uruchomieniem otworz plik config/db.php i uzupelnij dane:

  define('DB_HOST', 'localhost');
  define('DB_NAME', 'movie_db');
  define('DB_USER', 'root');      // twoj uzytkownik MySQL
  define('DB_PASS', '');          // twoje haslo MySQL (domyslnie puste)

================================================================
URUCHOMIENIE
================================================================

  1. Skopiuj folder MOVIE_PROJECT do katalogu: C:/xampp/htdocs/
  2. Uruchom XAMPP — Apache i MySQL musza byc aktywne (zielone)
  3. Skonfiguruj plik config/db.php (patrz wyzej)
  4. Zaimportuj baze danych movie.sql przez phpMyAdmin
  5. Otworz przegladarke i wejdz na: http://localhost/MOVIE_PROJECT/index.php

================================================================
STRUKTURA PROJEKTU
================================================================

MOVIE_PROJECT/
|
+-- index.php                  -- strona glowna (landing page)
|
+-- pages/
|   +-- hall.php               -- strona powitalna po zalogowaniu
|   +-- index.php              -- lista filmow z wyszukiwarka i filtrami
|   +-- reviews.php            -- recenzje spolecznosci
|   +-- top.php                -- rankingi i najlepiej oceniane filmy
|   +-- watchlist.php          -- osobista lista do obejrzenia
|   +-- ratings.php            -- historia ocen uzytkownika
|   +-- login.php              -- logowanie
|   +-- register.php           -- rejestracja
|   +-- create.php             -- dodawanie filmu (tylko admin)
|   +-- edit.php               -- edycja filmu (tylko admin)
|   +-- delete.php             -- usuwanie filmu (tylko admin)
|   +-- users.php              -- zarzadzanie uzytkownikami (tylko admin)
|
+-- actions/
|   +-- login_user.php         -- obsluga logowania
|   +-- register_user.php      -- obsluga rejestracji
|   +-- logout.php             -- wylogowanie
|   +-- store.php              -- zapisywanie nowego filmu
|   +-- update.php             -- aktualizacja danych filmu
|   +-- destroy.php            -- usuwanie filmu
|   +-- rate_movie.php         -- wystawianie i aktualizacja oceny
|   +-- watchlist_toggle.php   -- dodawanie/usuwanie z watchlisty
|
+-- config/
|   +-- db.php                 -- konfiguracja polaczenia z baza danych
|
+-- includes/
|   +-- header.php             -- wspolny naglowek (dołaczany na kazdej stronie)
|   +-- footer.php             -- wspolna stopka
|   +-- auth.php               -- sprawdzanie czy uzytkownik jest zalogowany
|   +-- admin.php              -- sprawdzanie czy uzytkownik jest adminem
|
+-- assets/
|   +-- css/
|   |   +-- style.css          -- glowny arkusz stylow
|   |   +-- auth.css           -- style stron logowania i rejestracji
|   +-- images/                -- obrazy tla i grafiki
|
+-- sql/
    +-- movie.sql              -- schemat bazy danych + dane testowe

================================================================
TABELE W BAZIE DANYCH
================================================================

  users      -- uzytkownicy (id, username, email, password, role)
  movies     -- filmy (id, title, genre, release_year)
  reviews    -- recenzje (id, user_id, movie_title, rating, body)
  ratings    -- oceny (id, user_id, movie_id, score)
  watchlist  -- lista do obejrzenia (id, user_id, movie_id, added_at)

================================================================
UWAGI
================================================================

  - Niezalogowany uzytkownik nie ma dostepu do zadnej podstrony,
    nawet wpisujac adres URL bezposrednio w przegladarce.
  - Funkcje admina (dodawanie/edycja/usuwanie filmow, zarzadzanie
    uzytkownikami) sa widoczne tylko po zalogowaniu na konto admina.
  - Hasla w bazie sa przechowywane w formie zaszyfrowanej (password_hash).