.    Lejupielādēt visus api failus:
Step 1 - git clone *github links*
    Atvērt api mapi:
Step 2 - cd *mapes nosaukums*
    Lejupielādē composer failus un artisan nākamajiem soļiem: 
Step 2 - composer install vai composer i
    Izveidot failu, kas atbild par visu datubāzes sasaisti:
Step 3 - Izveidot kopiju .env exmaple failam un pārsaukt viņu par .env
    Izveidot savienojumu ar datubāzi ievietojot nepieciešamos datus:
Step 4 - Doties pie rindiņam - 
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=bigapi
DB_USERNAME=root
DB_PASSWORD=root
noņemt visus # un ievietot savas datubāzes portu
    Palaiž datubāzi, lai var izmantot migrate:
Step 5 - Palaist savu datubāzi (laragon/mamp)
    Izveido un ievieto visas tabulas un rindiņas, kas tika izveidota migrate failā:
step 6 - php artisan migrate
    Palaiž API jeb laravel projektu:
step 7 - php artisan serve

Pēc 4. soļa api vajadzētu būt pieejamam visiem.
